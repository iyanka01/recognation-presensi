<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SppPembayaran extends Model
{
    protected $fillable = ['departemen_id', 'bendahara_account_id', 'nama_petugas', 'nama_penyetor', 'tanggal_bayar', 'metode', 'referensi', 'total', 'nomor_kuitansi', 'urutan_kuitansi',
        'jenis_pemasukan', 'keterangan', 'kode_rekening', 'kode_sumber_dana', 'bukti', 'request_id'];

    protected $casts = ['tanggal_bayar' => 'date', 'total' => 'integer'];

    public function nomorCetak(): string
    {
        return $this->nomor_kuitansi
            ?? ($this->tagihans->first()?->jenis_iuran_id ? 'IUR' : 'SPP').'-'.str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    public function tagihans(): HasMany
    {
        return $this->hasMany(SppTagihan::class)->orderBy('periode');
    }

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }
}
