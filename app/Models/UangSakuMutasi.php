<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UangSakuMutasi extends Model
{
    protected $fillable = [
        'uang_saku_rekening_id', 'bendahara_account_id', 'request_id', 'jenis', 'nominal', 'saldo_setelah', 'keterangan',
    ];

    protected $casts = ['nominal' => 'integer', 'saldo_setelah' => 'integer'];
}
