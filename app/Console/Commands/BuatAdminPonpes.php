<?php

namespace App\Console\Commands;

use App\Models\Ponpes\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BuatAdminPonpes extends Command
{
    protected $signature = 'ponpes:buat-admin {username}';

    protected $description = 'Buat akun Admin Ponpes';

    public function handle(): int
    {
        $password = $this->secret('Kata sandi Admin Ponpes');
        $validator = Validator::make([
            'username' => $this->argument('username'),
            'password' => $password,
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ], [
            'username' => 'required|alpha_dash|max:100|unique:ponpes_admins',
            'password' => 'required|string|min:12|max:255|confirmed',
        ], [
            'username.unique' => 'Nama pengguna Admin Ponpes sudah dipakai.',
            'username.alpha_dash' => 'Nama pengguna hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'password.required' => 'Masukkan kata sandi Admin Ponpes.',
            'password.min' => 'Kata sandi Admin Ponpes harus minimal 12 karakter.',
            'password.max' => 'Kata sandi Admin Ponpes maksimal 255 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        Admin::create($validator->validated());
        $this->info('Akun Admin Ponpes berhasil dibuat.');

        return self::SUCCESS;
    }
}
