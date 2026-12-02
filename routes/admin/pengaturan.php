<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaturanLembagaController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\BackupController;

Route::get('pengaturan-departemen', [\App\Http\Controllers\DepartemenController::class, 'editPengaturan'])->name('pengaturan-departemen.edit');
Route::put('pengaturan-departemen', [\App\Http\Controllers\DepartemenController::class, 'updatePengaturan'])->name('pengaturan-departemen.update');
Route::get('gps-cabang', [\App\Http\Controllers\DepartemenController::class, 'editGps'])->name('gps-cabang.edit');
Route::put('gps-cabang', [\App\Http\Controllers\DepartemenController::class, 'updateGps'])->name('gps-cabang.update');

// Pengaturan Lembaga (Khusus Admin Pusat)
Route::middleware('pusat')->group(function () {
    Route::get('pengaturan-lembaga', [PengaturanLembagaController::class, 'index'])->name('pengaturan-lembaga.index');
    Route::post('pengaturan-lembaga', [PengaturanLembagaController::class, 'store'])->name('pengaturan-lembaga.store');
    Route::post('pengaturan-lembaga/test-wa', [PengaturanLembagaController::class, 'testWhatsApp'])->name('pengaturan-lembaga.test-wa');
});

// Pengaturan Akun
Route::get('pengaturan-akun', [AkunController::class, 'index'])->name('pengaturan-akun.index');
Route::post('pengaturan-akun', [AkunController::class, 'update'])->name('pengaturan-akun.update');

// Backup & Restore Database (Khusus Admin Pusat)
Route::middleware('pusat')->group(function () {
    Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/create', [BackupController::class, 'create'])->name('backup.create');
    Route::get('backup/download/{file}', [BackupController::class, 'download'])->name('backup.download');
    Route::delete('backup/delete/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');
    Route::post('backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::post('backup/tarik-api', [BackupController::class, 'tarikApi'])->name('backup.tarikApi');
});
