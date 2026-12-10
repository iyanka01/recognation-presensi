<?php

namespace App\Services\Keuangan;

use App\Models\BendaharaAccount;
use App\Models\Departemen;
use App\Models\SppPembayaran;
use App\Models\SppTagihan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class CatatPembayaranSpp
{
    public function __construct(private NomorKuitansi $nomor, private ReferensiPembayaran $referensi) {}

    /** @param Collection<int, SppTagihan> $tagihan Tagihan yang sudah dikunci dan diperiksa oleh pemanggil. */
    public function catat(BendaharaAccount $akun, Collection $tagihan, string $tanggal, string $metode, ?string $referensi = null, ?string $penyetor = null): SppPembayaran
    {
        $unit = Departemen::lockForUpdate()->findOrFail($tagihan->first()->departemen_id);
        $kodeBawaan = $this->referensi->untukTagihan($unit, $tagihan)->uniqueStrict();
        if ($kodeBawaan->count() > 1) {
            throw ValidationException::withMessages(['tagihan_ids' => 'Bayar terpisah jika kode rekening atau sumber dana tagihannya berbeda.']);
        }
        $pembayaran = SppPembayaran::create($this->nomor->buat($unit, $tanggal) + $kodeBawaan->first() + [
            'departemen_id' => $tagihan->first()->departemen_id,
            'bendahara_account_id' => $akun->id,
            'nama_penyetor' => $penyetor,
            'nama_petugas' => $akun->guru->nama_lengkap,
            'tanggal_bayar' => $tanggal,
            'metode' => $metode,
            'referensi' => $referensi,
            'total' => $tagihan->sum('nominal'),
        ]);

        SppTagihan::whereKey($tagihan->modelKeys())->update(['spp_pembayaran_id' => $pembayaran->id]);

        return $pembayaran;
    }
}
