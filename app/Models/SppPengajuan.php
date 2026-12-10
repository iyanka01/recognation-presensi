<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SppPengajuan extends Model
{
    public const STATUS = [
        'menunggu' => 'Menunggu verifikasi',
        'perbaikan' => 'Perlu perbaikan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'siswa_id', 'departemen_id', 'bendahara_account_id', 'spp_pembayaran_id',
        'nama_siswa', 'tanggal_transfer', 'bukti', 'total', 'status', 'catatan',
    ];

    protected $casts = ['tanggal_transfer' => 'date', 'total' => 'integer'];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    public function tagihans(): BelongsToMany
    {
        return $this->belongsToMany(SppTagihan::class, 'spp_pengajuan_tagihan')->orderBy('periode');
    }
}
