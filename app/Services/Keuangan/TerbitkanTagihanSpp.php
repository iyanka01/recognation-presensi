<?php

namespace App\Services\Keuangan;

use App\Models\Departemen;
use App\Models\Siswa;
use App\Models\SppKeringanan;
use App\Models\SppTagihan;
use App\Models\SppTarif;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TerbitkanTagihanSpp
{
    public function terbitkan(string $unitId, string $periode, string $jatuhTempo, ?string $kelasId = null, ?int $petugasId = null, ?array $pratinjau = null, ?array $siswaIds = null): int
    {
        return DB::transaction(function () use ($unitId, $kelasId, $periode, $jatuhTempo, $petugasId, $pratinjau, $siswaIds) {
            $unit = Departemen::lockForUpdate()->findOrFail($unitId);
            $tarif = SppTarif::find($unit->id);
            if ($pratinjau === null && (!$unit->spp_jenis_terdaftar || $unit->status !== 'Aktif' || !$tarif)) {
                return 0;
            }
            if ($tarif?->mulai_tagihan && (Carbon::parse($periode)->lt($tarif->mulai_tagihan)
                || Carbon::parse($periode)->gte($tarif->mulai_tagihan->copy()->addMonths($tarif->jumlah_cicilan)))) {
                if ($pratinjau === null) {
                    return 0;
                }
                throw ValidationException::withMessages(['bulan' => 'Bulan ini di luar periode cicilan SPP yang diatur.']);
            }
            $siswa = $this->calonTagihan($unit->id, $kelasId, $periode)->when($siswaIds !== null, fn (Builder $query) => $query->whereIn('id', $siswaIds))
                ->orderBy('id')->lockForUpdate()->with('kelas')->get();

            if ($siswa->isEmpty()) {
                return 0;
            }
            if ($pratinjau !== null && ($tarif?->nominal !== (int) $pratinjau['nominal_pratinjau'] || $siswa->count() !== (int) $pratinjau['jumlah_pratinjau'])) {
                throw ValidationException::withMessages(['pratinjau' => 'Tarif atau jumlah siswa berubah. Buka kembali pratinjau sebelum menerbitkan.']);
            }
            $potongan = $this->potongan($unit->id, $periode, $siswa->pluck('id'), $tarif->nominal);
            $totalSebelumPotongan = $siswa->count() * $tarif->nominal;
            if ($pratinjau !== null && $totalSebelumPotongan - $potongan->sum() !== (int) ($pratinjau['total_pratinjau'] ?? $totalSebelumPotongan)) {
                throw ValidationException::withMessages(['pratinjau' => 'Keringanan berubah. Buka kembali pratinjau sebelum menerbitkan.']);
            }

            foreach ($siswa as $anak) {
                $nilaiPotongan = $potongan->get($anak->id, 0);
                SppTagihan::create([
                    'siswa_id' => $anak->id,
                    'departemen_id' => $unit->id,
                    'bendahara_account_id' => $petugasId,
                    'nama_siswa' => $anak->nama_lengkap,
                    'nis' => $anak->nis,
                    'kelas' => $anak->kelas->nama_rombel,
                    'periode' => $periode,
                    'jatuh_tempo' => $jatuhTempo,
                    'nominal_awal' => $tarif->nominal,
                    'potongan' => $nilaiPotongan,
                    'nominal' => $tarif->nominal - $nilaiPotongan,
                ]);
            }

            return $siswa->count();
        }, 3);
    }

    public function potongan(string $departemenId, string $periode, Collection $siswa, int $tarif): Collection
    {
        return SppKeringanan::where('departemen_id', $departemenId)->whereDate('periode', $periode)
            ->whereIn('siswa_id', $siswa)->get()->mapWithKeys(fn (SppKeringanan $item) => [
                $item->siswa_id => $item->nilaiPotongan($tarif),
            ]);
    }

    public function calonTagihan(string $departemenId, ?string $kelasId, string $periode): Builder
    {
        return Siswa::where('status', 'Aktif')
            ->whereHas('kelas', fn (Builder $kelas) => $kelas->where('departemen_id', $departemenId))
            ->when($kelasId, fn (Builder $siswa) => $siswa->where('kelas_id', $kelasId))
            ->whereNotIn('id', SppTagihan::whereDate('periode', $periode)->whereNull('jenis_iuran_id')->whereNotNull('siswa_id')->select('siswa_id'));
    }
}
