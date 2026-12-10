<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SppKeringanan extends Model
{
    protected $fillable = ['siswa_id', 'departemen_id', 'bendahara_account_id', 'periode', 'bebas', 'potongan', 'alasan'];

    protected $casts = ['periode' => 'date', 'bebas' => 'boolean', 'potongan' => 'integer'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function nilaiPotongan(int $tarif): int
    {
        return $this->bebas ? $tarif : min($tarif, $this->potongan);
    }
}
