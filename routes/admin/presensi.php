<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\PengaturanJamController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\IzinController;

// Pengaturan Jam Absensi
Route::get('jam-absensi', [PengaturanJamController::class, 'index'])->name('jam-absensi.index');
Route::post('jam-absensi', [PengaturanJamController::class, 'store'])->name('jam-absensi.store');
Route::put('jam-absensi/{id}', [PengaturanJamController::class, 'update'])->name('jam-absensi.update');
Route::delete('jam-absensi/{id}', [PengaturanJamController::class, 'destroy'])->name('jam-absensi.destroy');

// Hari Libur
Route::get('hari-libur', [HariLiburController::class, 'index'])->name('hari-libur.index');
Route::post('hari-libur', [HariLiburController::class, 'store'])->name('hari-libur.store');
Route::patch('hari-libur/{id}/cakupan', [HariLiburController::class, 'review'])->name('hari-libur.review');
Route::delete('hari-libur/{id}', [HariLiburController::class, 'destroy'])->name('hari-libur.destroy');

// Perizinan Siswa / Guru (Admin Input, Approval & Monitoring)
Route::get('izin', [IzinController::class, 'index'])->name('izin.index');
Route::post('izin', [IzinController::class, 'store'])->name('izin.store');
Route::post('izin/{id}/approve', [IzinController::class, 'approve'])->name('izin.approve');
Route::post('izin/{id}/reject', [IzinController::class, 'reject'])->name('izin.reject');
Route::delete('izin/{id}', [IzinController::class, 'destroy'])->name('izin.destroy');

// Presensi Harian & Scanner QR
Route::get('scan', [PresensiController::class, 'scan'])->name('presensi.scan');
Route::post('scan/process', [PresensiController::class, 'processScan'])->name('presensi.process');
Route::post('presensi/bulk-delete', [PresensiController::class, 'bulkDestroy'])->name('presensi.bulkDestroy');
Route::post('presensi/{id}/unlock', [PresensiController::class, 'unlock'])->name('presensi.unlock');
Route::get('presensi', [PresensiController::class, 'index'])->name('presensi.index');
