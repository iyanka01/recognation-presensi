<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Services\AbsensiMapel\AbsensiMapelService;
use App\Services\Presensi\PresensiScheduleService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function __construct(
        private PresensiScheduleService $scheduleService,
        private AbsensiMapelService $absensiMapel,
    ) {}

    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today()->toDateString();
        $hariIni = Carbon::now()->locale('id')->dayName;

        $jadwalHariIni = $this->absensiMapel->getJadwalMengajarList($guru, $today)['jadwals'];

        // Presensi guru hari ini (masuk/pulang)
        $presensiHariIni = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Statistik ringkas
        $stat = [
            'jadwal_hari_ini' => $jadwalHariIni->count(),
            'total_jadwal'    => JadwalPelajaran::where('guru_id', $guru->id)->count(),
            'kelas_diajar'    => JadwalPelajaran::where('guru_id', $guru->id)->distinct('kelas_id')->count('kelas_id'),
            'sudah_diisi'     => $jadwalHariIni->where('total_terisi', '>', 0)->count(),
        ];

        // Cek apakah guru terkunci karena tidak absen pulang hari sebelumnya
        $lockedPresensi = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', '<', $today)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->where('is_unlocked', false)
            ->orderBy('tanggal', 'desc')
            ->first();

        // Pengaturan jam sekolah guru hari ini (dengan fallback jika hari belum diatur)
        $pengaturanJam = $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni, $presensiHariIni);
        $liburHariIni = $this->scheduleService->cekHariLibur($today, PresensiScheduleService::departemenPresensi($guru, $presensiHariIni));

        // Pengumuman aktif terbaru untuk guru
        $pengumumanTerbaru = \App\Models\Pengumuman::where('is_aktif', true)
            ->whereIn('target', ['semua', 'guru'])
            ->orderBy('created_at', 'desc')
            ->first();

        // Kegiatan Khusus Siswa (Guru bertindak menyeken siswa)
        // Sasaran: Siswa / Rombel (bukan 'Khusus Guru'), status aktif / hari ini
        $kegiatanSiswaHariIni = \App\Models\KegiatanKhusus::where('status', '!=', 'Selesai')
            ->where('sasaran_peserta', '!=', 'Khusus Guru')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('dashboard-guru', [
            'guru'                  => $guru,
            'jadwalHariIni'         => $jadwalHariIni,
            'hariIni'               => $hariIni,
            'stat'                  => $stat,
            'pengaturan'            => PengaturanLembaga::first(),
            'presensiHariIni'       => $presensiHariIni,
            'lockedPresensi'        => $lockedPresensi,
            'pengaturanJam'         => $pengaturanJam,
            'liburHariIni'          => $liburHariIni,
            'pengumumanTerbaru'     => $pengumumanTerbaru,
            'kegiatanSiswaHariIni'  => $kegiatanSiswaHariIni,
        ]);
    }
}

