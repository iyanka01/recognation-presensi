<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Models\PresensiMapel;
use App\Services\Presensi\PresensiScheduleService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function __construct(private PresensiScheduleService $scheduleService) {}

    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today()->toDateString();
        $hariIni = Carbon::now()->locale('id')->dayName;

        // Jadwal mengajar hari ini (sesuai hari saat ini)
        $jadwalHariIni = JadwalPelajaran::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guru->id)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        // Presensi guru hari ini (masuk/pulang)
        $presensiHariIni = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', $today)
            ->first();

        $sudahAbsenMasuk = ($presensiHariIni && !empty($presensiHariIni->jam_masuk));

        $now = Carbon::now();
        $tanggalObj = Carbon::today();
        foreach ($jadwalHariIni as $j) {
            $j->total_terisi = PresensiMapel::where('jadwal_id', $j->id)->whereDate('tanggal', $today)->count();
            $j->total_siswa  = $j->kelas ? $j->kelas->siswa()->count() : 0;

            // Cek apakah pas di rentang jam pelajaran hari ini
            $start = $tanggalObj->copy()->setTimeFromTimeString($j->jam_mulai);
            $end   = $tanggalObj->copy()->setTimeFromTimeString($j->jam_selesai);
            
            // Guru HANYA bisa absen mapel jika sudah melakukan absen masuk hari ini
            $j->can_absen = $sudahAbsenMasuk && $now->between($start, $end);
            $j->belum_absen_masuk = !$sudahAbsenMasuk;
            $j->is_past   = $now->gt($end);
            $j->is_future = $now->lt($start);
        }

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
        $pengaturanJam = $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni);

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
            'pengumumanTerbaru'     => $pengumumanTerbaru,
            'kegiatanSiswaHariIni'  => $kegiatanSiswaHariIni,
        ]);
    }
}

