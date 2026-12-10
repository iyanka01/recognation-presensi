<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeuanganPengeluaran extends Model
{
    protected $fillable = [
        'departemen_id', 'bendahara_account_id', 'tanggal', 'sumber', 'kategori', 'keterangan', 'nominal', 'request_id', 'bukti', 'penerima',
        'nomor_kuitansi', 'urutan_kuitansi', 'kode_rekening', 'kode_sumber_dana',
    ];

    protected $casts = ['tanggal' => 'date', 'nominal' => 'integer', 'penerima' => 'array'];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }
}
