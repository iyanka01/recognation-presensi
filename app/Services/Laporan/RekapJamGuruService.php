<?php

namespace App\Services\Laporan;

use App\Models\Departemen;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\JurnalMengajar;
use App\Models\PengaturanLembaga;
use App\Services\Security\DepartemenScopeService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class RekapJamGuruService
{
    public function getDetailData(array $filters, string $guruId): array
    {
        $departemenId = DepartemenScopeService::resolveDepartemenId(($filters['departemen_id'] ?? null));
        $guru = DepartemenScopeService::applyGuruDepartemenFilter(Guru::query(), $departemenId)->findOrFail($guruId);
        $dari = $filters['dari'] ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $filters['sampai'] ?? Carbon::today()->toDateString();

        $jurnals = $this->jurnalQuery($dari, $sampai, $departemenId)
            ->whereHas('jadwal', fn ($jadwal) => $jadwal->where('guru_id', $guruId))
            ->orderBy('tanggal')
            ->get();

        $totalJam = $jurnals->sum('jumlah_jam');
        $totalPertemuan = $jurnals->count();

        $firstJadwal = $jurnals->first()?->jadwal ?? JadwalPelajaran::with('kelas.departemen.kepalaSekolah')->where('guru_id', $guruId)->first();
        $selectedDepartemen = $departemenId && $departemenId !== 'all'
            ? Departemen::with('kepalaSekolah')->findOrFail($departemenId)
            : ($firstJadwal?->kelas?->departemen ?? $guru->departemen);

        return [
            'guru' => $guru,
            'jurnals' => $jurnals,
            'totalJam' => $totalJam,
            'totalPertemuan' => $totalPertemuan,
            'dari' => $dari,
            'sampai' => $sampai,
            'pengaturan' => PengaturanLembaga::first(),
            'selectedDepartemen' => $selectedDepartemen,
        ];
    }

    public function getRekapData(array $filters): array
    {
        $dari = $filters['dari'] ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $filters['sampai'] ?? Carbon::today()->toDateString();
        $guruId = ($filters['guru_id'] ?? null);
        $departemenId = DepartemenScopeService::resolveDepartemenId(($filters['departemen_id'] ?? null));

        $departemens = Departemen::orderBy('nama_departemen')->get();

        $guruQuery = DepartemenScopeService::applyGuruDepartemenFilter(
            Guru::query()->orderBy('nama_lengkap'),
            $departemenId
        );
        if ($guruId) {
            $guruQuery->where('id', $guruId);
        }
        $gurus = $guruQuery->get();

        $jurnals = $this->jurnalQuery($dari, $sampai, $departemenId)
            ->whereHas('jadwal', fn ($jadwal) => $jadwal->whereIn('guru_id', $gurus->modelKeys()))
            ->get()
            ->groupBy('jadwal.guru_id');

        $rekap = collect();

        foreach ($gurus as $g) {
            $guruJurnals = $jurnals->get($g->id, collect());

            // Jadwal aktif mingguan guru
            $jadwalQuery = JadwalPelajaran::where('guru_id', $g->id)->with(['mataPelajaran', 'kelas']);
            if ($departemenId && $departemenId !== 'all') {
                $jadwalQuery->whereHas('kelas', function ($q) use ($departemenId) {
                    $q->where('departemen_id', $departemenId);
                });
            }
            $jadwals = $jadwalQuery->get();

            // Jika filter departemen dipilih dan guru tidak punya jadwal/jurnal di departemen tsb, lewati
            if ($departemenId && $departemenId !== 'all' && $guruJurnals->isEmpty() && $jadwals->isEmpty()) {
                continue;
            }

            // Rincian per mapel yang diajar
            $mapelSummary = [];
            foreach ($guruJurnals as $jurnal) {
                $mapelNama = $jurnal->jadwal->mataPelajaran->nama_mapel ?? 'Mapel Lain';
                if (!isset($mapelSummary[$mapelNama])) {
                    $mapelSummary[$mapelNama] = [
                        'nama_mapel' => $mapelNama,
                        'total_jam' => 0,
                        'total_pertemuan' => 0,
                    ];
                }
                $mapelSummary[$mapelNama]['total_jam'] += (int) $jurnal->jumlah_jam;
                $mapelSummary[$mapelNama]['total_pertemuan'] += 1;
            }

            $totalJam = $guruJurnals->sum('jumlah_jam');
            $totalPertemuan = $guruJurnals->count();

            $rekap->push((object)[
                'guru' => $g,
                'total_jam' => $totalJam,
                'total_pertemuan' => $totalPertemuan,
                'total_jadwal_mingguan' => $jadwals->count(),
                'mapel_summary' => array_values($mapelSummary),
            ]);
        }

        $selectedDepartemen = ($departemenId && $departemenId !== 'all') ? Departemen::with('kepalaSekolah')->find($departemenId) : null;

        return [
            'rekap' => $rekap,
            'gurus' => Guru::orderBy('nama_lengkap')->get(),
            'departemens' => $departemens,
            'filterDepartemen' => $departemenId,
            'selectedDepartemen' => $selectedDepartemen,
            'dari' => $dari,
            'sampai' => $sampai,
            'filterGuru' => $guruId,
            'totalSemuaJam' => $rekap->sum('total_jam'),
            'totalSemuaPertemuan' => $rekap->sum('total_pertemuan'),
            'pengaturan' => PengaturanLembaga::first(),
        ];
    }

    private function jurnalQuery(string $dari, string $sampai, ?string $departemenId): Builder
    {
        return JurnalMengajar::with(['jadwal.mataPelajaran', 'jadwal.kelas'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->when($departemenId && $departemenId !== 'all', fn ($query) => $query->whereHas(
                'jadwal.kelas', fn ($kelas) => $kelas->where('departemen_id', $departemenId)
            ));
    }
}
