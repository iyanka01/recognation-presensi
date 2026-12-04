<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateKartuId extends Model
{
    protected $table = 'template_kartu_ids';
    protected $fillable = ['departemen_id', 'nama', 'gambar'];
}
