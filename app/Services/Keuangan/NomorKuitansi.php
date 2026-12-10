<?php

namespace App\Services\Keuangan;

use App\Models\Departemen;
use App\Models\KeuanganPengeluaran;
use App\Models\SppPembayaran;
use Illuminate\Support\Facades\DB;

class NomorKuitansi
{
    /** Panggil di dalam transaksi yang sudah mengunci baris departemen. */
    public function buat(Departemen $unit, string $tanggal, bool $pengeluaran = false): array
    {
        $tahunBuku = DB::table('keuangan_referensis')
            ->where('departemen_id', $unit->id)->where('jenis', 'tahun-buku')
            ->where('mulai', '<=', $tanggal)->where('selesai', '>=', $tanggal)
            ->lockForUpdate()->value('kode');

        $awalan = sprintf('%s-%s-%s-', $pengeluaran ? 'KK' : 'KM', $unit->kode_departemen, $tahunBuku ?? substr($tanggal, 0, 4));
        $query = $pengeluaran ? KeuanganPengeluaran::query() : SppPembayaran::query();
        $panjangAwalan = mb_strlen($awalan);
        $urutan = (int) $query->whereRaw('LOWER(SUBSTR(nomor_kuitansi, 1, ?)) = LOWER(?)', [$panjangAwalan, $awalan])
            ->whereRaw("SUBSTR(nomor_kuitansi, ?) NOT LIKE '%-%'", [$panjangAwalan + 1])
            ->orderByDesc('urutan_kuitansi')->lockForUpdate()->value('urutan_kuitansi') + 1;

        return [
            'nomor_kuitansi' => $awalan.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT),
            'urutan_kuitansi' => $urutan,
        ];
    }
}
