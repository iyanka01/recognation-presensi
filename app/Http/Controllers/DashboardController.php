<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\Guru;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Guru login → tampilkan dashboard guru
        if (Auth::guard('guru')->check()) {
            return app(\App\Http\Controllers\GuruDashboardController::class)->index();
        }

        $today = Carbon::today()->toDateString();
        $scopedDepId = \App\Services\Security\DepartemenScopeService::currentDepartemenId();

        $siswaQuery = Siswa::query()
            ->when($scopedDepId, fn($q) => $q->whereHas('kelas', fn($k) => $k->where('departemen_id', $scopedDepId)));
        $guruQuery = \App\Services\Security\DepartemenScopeService::applyGuruDepartemenFilter(Guru::query(), $scopedDepId);

        // Total Siswa & Guru Aktif
        $totalSiswa = (clone $siswaQuery)->count();
        $totalGuru = (clone $guruQuery)->count();

        $allowedSiswaIds = $scopedDepId ? (clone $siswaQuery)->pluck('id') : null;
        $allowedGuruIds = $scopedDepId ? (clone $guruQuery)->pluck('id') : null;

        $scopePresensi = function ($query) use ($scopedDepId, $allowedSiswaIds, $allowedGuruIds) {
            if (!$scopedDepId) {
                return $query;
            }
            return $query->where(function ($q) use ($allowedSiswaIds, $allowedGuruIds) {
                $q->where(function ($s) use ($allowedSiswaIds) {
                    $s->where('user_type', 'siswa')->whereIn('user_id', $allowedSiswaIds);
                })->orWhere(function ($g) use ($allowedGuruIds) {
                    $g->where('user_type', 'guru')->whereIn('user_id', $allowedGuruIds);
                });
            });
        };

        // Statistik Hari Ini
        $statHariIni = [
            'Hadir' => $scopePresensi(Presensi::where('tanggal', $today)->where('status', 'Hadir'))->count(),
            'Terlambat' => $scopePresensi(Presensi::where('tanggal', $today)->where('status', 'Terlambat'))->count(),
            'IzinSakit' => $scopePresensi(Presensi::where('tanggal', $today)->whereIn('status', ['Izin', 'Sakit']))->count(),
            'Alpa' => $scopePresensi(Presensi::where('tanggal', $today)->where('status', 'Alpa'))->count(),
        ];

        // Data Grafik: 7 Hari Terakhir
        $grafikTanggal = [];
        $grafikHadir = [];
        $grafikTerlambat = [];
        $grafikAbsen = []; // Izin/Sakit/Alpa
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->toDateString();
            
            $grafikTanggal[] = $date->locale('id')->isoFormat('D MMM');
            
            // Query per hari
            $hadir = $scopePresensi(Presensi::where('tanggal', $dateStr)->where('status', 'Hadir'))->count();
            $terlambat = $scopePresensi(Presensi::where('tanggal', $dateStr)->where('status', 'Terlambat'))->count();
            $absen = $scopePresensi(Presensi::where('tanggal', $dateStr)->whereIn('status', ['Izin', 'Sakit', 'Alpa']))->count();
            
            $grafikHadir[] = $hadir;
            $grafikTerlambat[] = $terlambat;
            $grafikAbsen[] = $absen;
        }

        // Top 5 Siswa Sering Terlambat (Bulan Ini)
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
        
        $topTerlambat = Presensi::where('user_type', 'siswa')
            ->when($scopedDepId, fn($q) => $q->whereIn('user_id', $allowedSiswaIds))
            ->where('status', 'Terlambat')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->select('user_id', DB::raw('count(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
            
        // Load data siswa untuk topTerlambat
        foreach($topTerlambat as $tt) {
            $tt->siswa = Siswa::find($tt->user_id);
        }

        return view('dashboard', compact('statHariIni', 'totalSiswa', 'totalGuru', 'grafikTanggal', 'grafikHadir', 'grafikTerlambat', 'grafikAbsen', 'topTerlambat'));
    }
}
