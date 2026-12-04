<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;

// Halaman Khusus Login Admin (Akses via /admin atau /admin/login)
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:login')->name('admin.login.post');
Route::get('admin', function () {
    if (auth()->guard('web')->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('admin.login');
})->name('admin.index');

Route::middleware('auth:web')->group(function () {
    Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('admin/logout', function () {
        return redirect()->route('admin.login');
    });

    require __DIR__.'/admin/pengaturan.php';
    require __DIR__.'/admin/master.php';
    require __DIR__.'/admin/presensi.php';
    require __DIR__.'/admin/laporan.php';
    require __DIR__.'/admin/pelanggaran.php';
    require __DIR__.'/admin/komunikasi.php';
    require __DIR__.'/admin/kegiatan.php';
});

// Terminal Scanner Kegiatan Khusus (Bisa diakses Admin & Guru)
Route::middleware('auth:web,guru')->group(function () {
    Route::get('kegiatan-khusus/{id}/scan', [\App\Http\Controllers\KegiatanKhususController::class, 'scan'])->name('kegiatan-khusus.scan');
    Route::post('kegiatan-khusus/{id}/scan/process', [\App\Http\Controllers\KegiatanKhususController::class, 'processScan'])->name('kegiatan-khusus.scan.process');
});
