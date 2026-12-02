<?php

namespace App\Http\Controllers\Ponpes\Laporan;

use App\Http\Controllers\Controller;
use App\Services\Ponpes\Jadwal\JadwalService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function presensi(Request $request, JadwalService $service)
    {
        return $this($request, $service);
    }

    public function jamMengajar(Request $request, JadwalService $service)
    {
        return $this($request, $service);
    }

    public function __invoke(Request $request, JadwalService $service)
    {
        $filters = $request->validate([
            'dari' => 'nullable|required_with:sampai|date_format:Y-m-d',
            'sampai' => 'nullable|required_with:dari|date_format:Y-m-d|after_or_equal:dari',
            'kelas' => 'nullable|integer|exists:ponpes_kelas,id',
            'santri' => 'nullable|uuid|exists:siswa,id',
            'bulan' => 'nullable|date_format:Y-m',
            'pengajar' => 'nullable|integer|exists:ponpes_pengajar,id',
            'cetak' => 'nullable|boolean',
            'detail' => 'nullable|boolean',
        ]);
        $dari = $filters['dari'] ?? today()->startOfMonth()->toDateString();
        $sampai = $filters['sampai'] ?? today()->toDateString();
        $kelas = $filters['kelas'] ?? null;
        $santri = $filters['santri'] ?? null;
        $bulan = $filters['bulan'] ?? null;
        $pengajarFilter = $filters['pengajar'] ?? null;
        $laporanJam = $request->routeIs('ponpes.rekap-jam');
        $detail = $laporanJam && ($filters['detail'] ?? false) && $pengajarFilter !== null;
        if ($bulan) {
            $dari = $bulan.'-01';
            $sampai = Carbon::parse($dari)->endOfMonth()->toDateString();
        }
        if (Carbon::parse($dari)->diffInDays($sampai) > 366) {
            return redirect()->route($request->route()->getName())->withErrors(['sampai' => 'Pilih periode maksimal 366 hari.']);
        }

        $jadwal = $service->query()->when($kelas, fn ($q) => $q->where('jadwal.kelas_id', $kelas))
            ->when($laporanJam && $pengajarFilter, fn ($q) => $q->where('jadwal.pengajar_id', $pengajarFilter))->get();
        $sessions = DB::table('ponpes_sesi')->whereIn('jadwal_id', $jadwal->pluck('id'))
            ->whereBetween('tanggal', [$dari, $sampai]);
        $presensi = DB::table('ponpes_presensi as presensi')->leftJoin('siswa', 'siswa.id', '=', 'presensi.siswa_id')
            ->joinSub(clone $sessions, 'sesi', 'sesi.id', '=', 'presensi.sesi_id')
            ->when($santri, fn ($q) => $q->where('siswa.id', $santri))
            ->select('sesi.tanggal', 'sesi.jadwal_id', 'presensi.status', 'presensi.siswa_id', 'siswa.nis')
            ->selectRaw('COALESCE(siswa.nama_lengkap, presensi.nama) as nama_lengkap')
            ->orderBy('sesi.tanggal')->orderBy('nama_lengkap')->get();
        $sesiTerisi = $sessions->get()->keyBy(fn ($sesi) => $sesi->jadwal_id.'|'.$sesi->tanggal);
        $libur = DB::table('ponpes_hari_libur')->get();
        $pengajarList = DB::table('ponpes_pengajar')->leftJoin('guru', 'guru.id', '=', 'ponpes_pengajar.guru_id')
            ->select('ponpes_pengajar.id', 'guru.nip')
            ->selectRaw('COALESCE(guru.nama_lengkap, ponpes_pengajar.nama) as nama')
            ->orderBy('nama')->get();
        $pengajarById = $pengajarList->keyBy('id');
        $jadwalRutin = $jadwal->filter(fn ($item) => $item->berlaku_mulai <= $sampai
            && ($item->berlaku_sampai === null || $item->berlaku_sampai >= $sampai))->countBy('pengajar_id');
        $ringkasan = fn ($id, $nama) => [
            'guru' => $nama, 'nip' => $pengajarById->get($id)?->nip,
            'jadwal' => $jadwalRutin->get($id, 0), 'jumlah_jam' => 0, 'menit_lama' => 0, 'sesi' => 0, 'mapel' => [],
        ];
        $rekap = $laporanJam && !$kelas ? $pengajarList
            ->filter(fn ($item) => !$pengajarFilter || $item->id == $pengajarFilter)
            ->mapWithKeys(fn ($item) => [$item->id => $ringkasan($item->id, $item->nama)])->all() : [];
        $sesiLaporan = [];
        $jadwalPerHari = $jadwal->groupBy('hari');
        foreach (CarbonPeriod::create($dari, $sampai) as $tanggal) {
            $date = $tanggal->toDateString();
            $isLibur = $libur->contains('tanggal', $date) || $libur->contains('hari', $tanggal->dayOfWeekIso);
            foreach ($jadwalPerHari->get($tanggal->dayOfWeekIso, collect()) as $item) {
                $sesi = $sesiTerisi->get($item->id.'|'.$date);
                if (!$sesi && ($isLibur || $date < $item->berlaku_mulai || ($item->berlaku_sampai && $date > $item->berlaku_sampai))) {
                    continue;
                }

                $pengajar = $item->pengajar_id;
                $rekap[$pengajar] ??= $ringkasan($pengajar, $item->guru);
                if ($sesi) {
                    $rekap[$pengajar]['mapel'][$item->mapel_id] ??= ['nama' => $item->mapel, 'jp' => 0];
                    $rekap[$pengajar]['mapel'][$item->mapel_id]['jp'] += $sesi->jumlah_jam ?? 0;
                }
                $rekap[$pengajar]['jumlah_jam'] += $sesi->jumlah_jam ?? 0;
                if (($sesi->jumlah_jam ?? null) === null) {
                    $rekap[$pengajar]['menit_lama'] += $sesi->menit ?? 0;
                }
                $rekap[$pengajar]['sesi'] += (int) ($sesi !== null);
                if ($date <= today()->toDateString()) {
                    $sesiLaporan[] = ['tanggal' => $date, 'jadwal' => $item, 'jurnal' => $sesi->jurnal ?? null, 'sesi' => $sesi];
                }
            }
        }

        $kelasList = DB::table('ponpes_kelas')->orderBy('nama')->get();
        $santriList = DB::table('siswa')->whereIn('id', DB::table('ponpes_anggota_kelas')->select('siswa_id'))
            ->orWhereIn('id', DB::table('ponpes_presensi')->select('siswa_id'))
            ->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);
        $pengaturan = DB::table('ponpes_pengaturan')->find(1);
        uasort($rekap, fn ($a, $b) => strnatcasecmp($a['guru'], $b['guru']));
        $tanggalMatriks = collect($sesiLaporan)->pluck('tanggal')->unique()->values();
        $matriks = $presensi->groupBy(fn ($row) => $row->siswa_id ?? 'riwayat:'.$row->nama_lengkap)
            ->map(fn ($rows) => [
                'santri' => $rows->first(),
                'tanggal' => $rows->groupBy('tanggal')->map->countBy('status'),
                'total' => $rows->countBy('status'),
            ])->sortBy('santri.nama_lengkap');

        $view = $request->routeIs('ponpes.presensi') ? 'ponpes.presensi.index'
            : (($filters['cetak'] ?? false) || $detail ? 'ponpes.laporan.cetak' : ($laporanJam ? 'ponpes.laporan.jam' : 'ponpes.laporan.index'));

        return view($view,
            compact('dari', 'sampai', 'bulan', 'kelas', 'santri', 'kelasList', 'santriList', 'rekap',
                'sesiLaporan', 'pengaturan', 'tanggalMatriks', 'matriks', 'laporanJam', 'pengajarFilter', 'pengajarList', 'detail'));
    }
}
