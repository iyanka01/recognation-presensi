<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Guru extends Authenticatable
{
    use HasUuids;

    protected $table = 'guru';
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id');
    }

    public function peringatan()
    {
        return $this->hasMany(PeringatanGuru::class, 'guru_id');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id');
    }

    public function departemens()
    {
        return $this->belongsToMany(Departemen::class, 'departemen_guru', 'guru_id', 'departemen_id')->withTimestamps();
    }
}
