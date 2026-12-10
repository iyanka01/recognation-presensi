<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppTarif extends Model
{
    protected $primaryKey = 'departemen_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['departemen_id', 'nominal', 'total_pembayaran', 'jumlah_cicilan', 'mulai_tagihan'];

    protected $casts = ['nominal' => 'integer', 'mulai_tagihan' => 'date'];
}
