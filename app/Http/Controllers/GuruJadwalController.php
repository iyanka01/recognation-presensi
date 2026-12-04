<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\PengaturanLembaga;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruJadwalController extends Controller
{
    const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request)
    {
        $guru = Auth::guard('guru')->user();
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $filters = $request->validate(['tanggal' => 'nullable|date_format:Y-m-d']);
        $tanggal = isset($filters['tanggal']) ? Carbon::parse($filters['tanggal']) : $today->copy();
        $hariLama = $request->query('hari');
        if (!isset($filters['tanggal']) && in_array($hariLama, self::HARI, true)) {
            $tanggal->startOfWeek(Carbon::MONDAY)->addDays(array_search($hariLama, self::HARI, true));
        }
        $selectedHari = self::HARI[$tanggal->dayOfWeekIso - 1];
        $awalPekan = $tanggal->copy()->startOfWeek(Carbon::MONDAY);

        // Ambil seluruh jadwal guru ini
        $allJadwals = JadwalPelajaran::with(['kelas.siswa', 'mataPelajaran'])
            ->where('guru_id', $guru->id)
            ->orderBy('jam_mulai')
            ->get();

        // Kelompokkan per hari
        $jadwalPerHari = [];
        $tanggalPerHari = [];
        foreach (self::HARI as $index => $h) {
            $jadwalPerHari[$h] = $allJadwals->where('hari', $h)->values();
            $tanggalPerHari[$h] = $awalPekan->copy()->addDays($index);
        }

        // Tambahkan metadata status jam untuk hari terpilih jika hari terpilih adalah hari ini
        foreach ($jadwalPerHari[$selectedHari] as $j) {
            $j->total_siswa = $j->kelas ? $j->kelas->siswa->count() : 0;

            if ($tanggal->isSameDay($today)) {
                $start = $tanggal->copy()->setTimeFromTimeString($j->jam_mulai);
                $end   = $tanggal->copy()->setTimeFromTimeString($j->jam_selesai);
                $j->can_absen = $now->between($start, $end);
                $j->is_past   = $now->gt($end);
                $j->is_future = $now->lt($start);
            } else {
                $j->can_absen = false;
                $j->is_past = false;
                $j->is_future = false;
            }
        }

        // Ringkasan statistik guru
        $totalJadwal = $allJadwals->count();
        $kelasCount = $allJadwals->pluck('kelas_id')->unique()->count();
        $mapelCount = $allJadwals->pluck('mata_pelajaran_id')->unique()->count();

        return view('guru.jadwal.index', [
            'guru' => $guru,
            'hariList' => self::HARI,
            'today' => $today,
            'tanggal' => $tanggal,
            'tanggalPerHari' => $tanggalPerHari,
            'selectedHari' => $selectedHari,
            'jadwalPerHari' => $jadwalPerHari,
            'currentJadwals' => $jadwalPerHari[$selectedHari],
            'totalJadwal' => $totalJadwal,
            'kelasCount' => $kelasCount,
            'mapelCount' => $mapelCount,
            'pengaturan' => PengaturanLembaga::first(),
        ]);
    }
}
