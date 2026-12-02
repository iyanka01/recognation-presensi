<?php

namespace App\Models\Ponpes;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'ponpes_admins';

    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed'];
}
