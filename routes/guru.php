<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth:guru')->group(function () {
    require __DIR__.'/guru/akun.php';
    require __DIR__.'/guru/akademik.php';
    require __DIR__.'/guru/layanan.php';
    require __DIR__.'/guru/presensi.php';
});
