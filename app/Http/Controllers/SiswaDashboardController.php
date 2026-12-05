<?php

namespace App\Http\Controllers;

use App\Http\Requests\Presensi\FilterPresensiSiswaRequest;
use App\Models\JadwalPelajaran;
use App\Models\PengaturanLembaga;
use App\Models\Pengumuman;
use App\Models\Presensi;
use App\Models\PresensiMapel;
use App\Services\Laporan\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    /**
     * Dashboard Utama Portal Siswa & Wali Murid
     */
    public function index(LaporanService $laporan)
    {
        $siswa = Auth::guard('siswa')->user();
        if ($siswa->kelas_id) {
            $siswa->load('kelas.waliKelas');
        }

        $today = Carbon::today()->toDateString();
        $hariIni = Carbon::now()->locale('id')->dayName;

        // Presensi harian hari ini
        $presensiHariIni = Presensi::where('user_type', 'siswa')
            ->where('user_id', $siswa->id)
            ->where(fn ($query) => $query->whereNull('status_approval')->orWhere('status_approval', 'approved'))
            ->whereDate('tanggal', $today)
            ->first();

        // Statistik presensi bulan berjalan
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth   = Carbon::now()->endOfMonth()->toDateString();

        $presensiBulanIni = Presensi::where('user_type', 'siswa')
            ->where('user_id', $siswa->id)
            ->where(fn ($query) => $query->whereNull('status_approval')->orWhere('status_approval', 'approved'))
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->get();
        $presensiBulanIni = $laporan->withMissingAttendance(
            $presensiBulanIni,
            $laporan->getHariEfektifDatesByRange(Carbon::parse($startOfMonth), Carbon::parse($endOfMonth), $siswa->kelas?->departemen_id)
        );

        $hadir     = $presensiBulanIni->where('status', 'Hadir')->count();
        $terlambat = $presensiBulanIni->where('status', 'Terlambat')->count();
        $sakit     = $presensiBulanIni->where('status', 'Sakit')->count();
        $izin      = $presensiBulanIni->where('status', 'Izin')->count();
        $alpa      = $presensiBulanIni->where('status', 'Alpa')->count();
        $totalRecord = $presensiBulanIni->count();

        $persentaseKehadiran = $totalRecord > 0
            ? round((($hadir + $terlambat) / $totalRecord) * 100, 1)
            : 100;

        // Pengumuman sekolah aktif terbaru
        $pengumuman = Pengumuman::where('is_aktif', true)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Jadwal pelajaran hari ini
        $jadwalHariIni = $siswa->kelas_id
            ? JadwalPelajaran::where('kelas_id', $siswa->kelas_id)
                ->where('hari', $hariIni)
                ->with(['mataPelajaran', 'guru'])
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        // Cek apakah siswa belum pernah ganti password (masih default siswa123)
        $needChangePassword = !$siswa->is_password_changed;

        return view('siswa-portal.beranda.index', [
            'siswa'               => $siswa,
            'presensiHariIni'     => $presensiHariIni,
            'stat'                => [
                'hadir'      => $hadir,
                'terlambat'  => $terlambat,
                'sakit'      => $sakit,
                'izin'       => $izin,
                'alpa'       => $alpa,
                'persentase' => $persentaseKehadiran,
            ],
            'pengumuman'          => $pengumuman,
            'jadwalHariIni'       => $jadwalHariIni,
            'hariIni'             => $hariIni,
            'needChangePassword'  => $needChangePassword,
            'lembaga'             => PengaturanLembaga::first(),
        ]);
    }

    /**
     * Riwayat Lengkap Presensi Harian & Mapel Siswa
     */
    public function presensi(FilterPresensiSiswaRequest $request, LaporanService $laporan)
    {
        $siswa = Auth::guard('siswa')->user();
        if ($siswa->kelas_id) {
            $siswa->load('kelas.waliKelas');
        }

        [$dari, $sampai] = $request->rentangTanggal();

        // Riwayat presensi harian
        $riwayatHarian = Presensi::where('user_type', 'siswa')
            ->where('user_id', $siswa->id)
            ->where(fn ($query) => $query->whereNull('status_approval')->orWhere('status_approval', 'approved'))
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'desc')
            ->get();
        $riwayatHarian = $laporan->withMissingAttendance(
            $riwayatHarian,
            $laporan->getHariEfektifDatesByRange(Carbon::parse($dari), Carbon::parse($sampai), $siswa->kelas?->departemen_id)
        )->sortByDesc('tanggal')->values();

        // Riwayat presensi mata pelajaran (E-KBM)
        $riwayatMapel = PresensiMapel::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$dari, $sampai])
            ->with(['jadwal.mataPelajaran', 'jadwal.guru', 'jadwal.kelas'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('siswa-portal.presensi.index', [
            'siswa'          => $siswa,
            'riwayatHarian'  => $riwayatHarian,
            'riwayatMapel'   => $riwayatMapel,
            'dari'           => $dari,
            'sampai'         => $sampai,
            'lembaga'        => PengaturanLembaga::first(),
        ]);
    }

    /**
     * Cetak Laporan Kehadiran EKBM Siswa (Format Resmi Kop & Tanda Tangan)
     */
    public function cetak(FilterPresensiSiswaRequest $request)
    {
        $siswa = Auth::guard('siswa')->user()->load('kelas.departemen.kepalaSekolah');

        [$dari, $sampai] = $request->rentangTanggal();

        // Ambil data kehadiran E-KBM
        $dataMapel = PresensiMapel::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$dari, $sampai])
            ->with(['jadwal.mataPelajaran', 'jadwal.guru', 'jadwal.kelas'])
            ->orderBy('tanggal', 'asc')
            ->get();

        $lembaga = PengaturanLembaga::first();

        return view('siswa-portal.presensi.cetak-ekbm', [
            'siswa'     => $siswa,
            'dataMapel' => $dataMapel,
            'dari'      => $dari,
            'sampai'    => $sampai,
            'lembaga'   => $lembaga,
        ]);
    }

    /**
     * Tampilkan Kartu Nama / ID Card Siswa
     */
    public function kartuNama()
    {
        $user = Auth::guard('siswa')->user();
        if ($user->kelas_id) {
            $user->load('kelas');
        }
        $type = 'siswa';
        return view('id-card', compact('user', 'type'));
    }


    /**
     * Jadwal Pelajaran Mingguan Kelas Siswa
     */
    public function jadwal(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        if ($siswa->kelas_id) {
            $siswa->load('kelas');
        }

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        $hariIni = $hariList[now()->dayOfWeekIso - 1];
        $hariDipilih = $request->query('hari');
        if (!in_array($hariDipilih, $hariList, true)) {
            $hariDipilih = $hariIni;
        }

        $jadwalHari = $siswa->kelas_id
            ? JadwalPelajaran::where('kelas_id', $siswa->kelas_id)
                ->where('hari', $hariDipilih)
                ->with(['mataPelajaran', 'guru'])
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        return view('siswa-portal.jadwal.index', [
            'siswa'          => $siswa,
            'hariList'       => $hariList,
            'hariIni'        => $hariIni,
            'hariDipilih'    => $hariDipilih,
            'jadwalHari'     => $jadwalHari,
            'lembaga'        => PengaturanLembaga::first(),
        ]);
    }
}
