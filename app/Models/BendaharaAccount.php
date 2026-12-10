<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class BendaharaAccount extends Authenticatable
{
    protected $fillable = ['guru_id', 'username', 'password', 'semua_instansi', 'aktif', 'versi_sesi'];

    protected $hidden = ['password'];

    protected $casts = ['semua_instansi' => 'boolean', 'aktif' => 'boolean', 'versi_sesi' => 'integer'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function departemens(): BelongsToMany
    {
        return $this->belongsToMany(Departemen::class, 'bendahara_departemen');
    }

    public function instansiAktif(): Builder
    {
        $query = $this->semua_instansi ? Departemen::query() : $this->departemens()->getQuery();

        return $query->where('departemen.status', 'Aktif');
    }
}
