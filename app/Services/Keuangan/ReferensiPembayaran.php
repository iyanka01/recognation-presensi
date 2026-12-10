<?php

namespace App\Services\Keuangan;

use App\Models\Departemen;
use App\Models\JenisIuran;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReferensiPembayaran
{
    public const KOLOM = [
        'kode_rekening' => 'kode-rekening',
        'kode_sumber_dana' => 'sumber-dana',
    ];

    public function daftar(?string $unit): Collection
    {
        return DB::table('keuangan_referensis')->where('departemen_id', $unit)
            ->whereIn('jenis', self::KOLOM)->where(fn ($q) => $q->whereNull('arus_kas')->orWhere('arus_kas', 'pemasukan'))->orderBy('kode')->get()->groupBy('jenis');
    }

    public function aturan(string $unit): array
    {
        $aturan = [];
        foreach (self::KOLOM as $kolom => $jenis) {
            $referensi = Rule::exists('keuangan_referensis', 'kode')->where('departemen_id', $unit)->where('jenis', $jenis);
            if ($jenis === 'kode-rekening') {
                $referensi->where(fn ($q) => $q->whereNull('arus_kas')->orWhere('arus_kas', 'pemasukan'));
            }
            $aturan[$kolom] = ['nullable', 'string', 'max:24', $referensi];
        }

        return $aturan;
    }

    public function dariJenis(Departemen $unit, ?JenisIuran $jenis): array
    {
        return [
            'kode_rekening' => $jenis ? $jenis->kode_rekening : $unit->spp_kode_rekening,
            'kode_sumber_dana' => $jenis ? $jenis->kode_sumber_dana : $unit->spp_kode_sumber_dana,
        ];
    }

    public function untukTagihan(Departemen $unit, Collection $tagihan): Collection
    {
        $jenis = JenisIuran::where('departemen_id', $unit->id)
            ->whereIn('id', $tagihan->pluck('jenis_iuran_id')->filter()->unique())->get()->keyBy('id');

        return $tagihan->mapWithKeys(fn ($item) => [
            $item->id => $this->dariJenis($unit, $jenis->get($item->jenis_iuran_id)),
        ]);
    }
}
