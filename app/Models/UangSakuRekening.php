<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UangSakuRekening extends Model
{
    protected $fillable = ['siswa_id', 'departemen_id', 'saldo'];

    protected $casts = ['saldo' => 'integer'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(UangSakuMutasi::class);
    }
}
