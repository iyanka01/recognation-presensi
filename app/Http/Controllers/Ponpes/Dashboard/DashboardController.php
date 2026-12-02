<?php

namespace App\Http\Controllers\Ponpes\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Ponpes\Jadwal\JadwalService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(JadwalService $service)
    {
        $tanggal = today();
        $statSantri = DB::table('siswa')->whereIn('id', DB::table('ponpes_anggota_kelas')->select('siswa_id'))
            ->selectRaw('jenis_kelamin, COUNT(*) as jumlah')->groupBy('jenis_kelamin')->pluck('jumlah', 'jenis_kelamin');
        $santri = $statSantri->sum();
        $kelas = DB::table('ponpes_kelas')->count();
        $mapel = DB::table('ponpes_mapel')->count();
        $pengajar = DB::table('ponpes_pengajar')->whereNotNull('guru_id')->count();
        $libur = $service->libur($tanggal);
        $jadwal = $libur ? collect() : $service->aktifPada($service->query(), $tanggal)->orderBy('mulai')->get();
        $selesai = DB::table('ponpes_sesi')->where('tanggal', $tanggal->toDateString())->pluck('jadwal_id');

        $jurnalTerbaru = $service->query()
            ->join('ponpes_sesi as sesi', 'sesi.jadwal_id', '=', 'jadwal.id')
            ->addSelect('sesi.tanggal', 'sesi.jurnal')
            ->orderByDesc('sesi.updated_at')->orderByDesc('sesi.id')->limit(4)->get();

        return view('ponpes.dashboard.index', compact(
            'tanggal', 'santri', 'statSantri', 'kelas', 'mapel', 'pengajar', 'libur', 'jadwal', 'selesai', 'jurnalTerbaru'
        ));
    }
}
