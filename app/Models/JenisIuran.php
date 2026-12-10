<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisIuran extends Model
{
    protected $fillable = ['departemen_id', 'nama', 'nominal', 'kode_rekening', 'kode_sumber_dana'];

    protected $casts = ['nominal' => 'integer'];
}
