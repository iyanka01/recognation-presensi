<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    use HasUuids;

    protected $table = 'admin_users';
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id');
    }

    public function isPusat(): bool
    {
        return ($this->role ?? 'pusat') !== 'departemen';
    }

    public function isDepartemen(): bool
    {
        return ($this->role ?? 'pusat') === 'departemen' && !empty($this->departemen_id);
    }

    public function scopedDepartemenId(): ?string
    {
        return $this->isDepartemen() ? $this->departemen_id : null;
    }
}
