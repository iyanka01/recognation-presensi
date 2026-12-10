<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SppTagihan extends Model
{
    protected $fillable = [
        'siswa_id', 'departemen_id', 'bendahara_account_id', 'nama_siswa', 'nis', 'kelas',
        'periode', 'jatuh_tempo', 'nominal',
        'jenis_iuran_id', 'nama_iuran', 'nominal_awal', 'potongan',
    ];

    protected $casts = ['nominal' => 'integer', 'nominal_awal' => 'integer', 'potongan' => 'integer',
        'periode' => 'date', 'jatuh_tempo' => 'date'];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }
}
