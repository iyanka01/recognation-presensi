<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UangSakuPengajuan extends Model
{
    public const STATUS = ['menunggu' => 'Menunggu verifikasi', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];

    protected $fillable = [
        'uang_saku_rekening_id', 'uang_saku_mutasi_id', 'bendahara_account_id', 'request_id',
        'nominal', 'tanggal_transfer', 'bukti', 'status', 'catatan',
    ];

    protected $casts = ['nominal' => 'integer', 'tanggal_transfer' => 'date'];

    public function rekening(): BelongsTo
    {
        return $this->belongsTo(UangSakuRekening::class, 'uang_saku_rekening_id');
    }
}
