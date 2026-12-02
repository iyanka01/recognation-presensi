<?php

use Illuminate\Support\Facades\Route;

// Kegiatan Khusus (CRUD Admin)
Route::get('kegiatan-khusus', [\App\Http\Controllers\KegiatanKhususController::class, 'index'])->name('kegiatan-khusus.index');
Route::post('kegiatan-khusus', [\App\Http\Controllers\KegiatanKhususController::class, 'store'])->name('kegiatan-khusus.store');
Route::put('kegiatan-khusus/{id}', [\App\Http\Controllers\KegiatanKhususController::class, 'update'])->name('kegiatan-khusus.update');
Route::delete('kegiatan-khusus/{id}', [\App\Http\Controllers\KegiatanKhususController::class, 'destroy'])->name('kegiatan-khusus.destroy');
Route::get('kegiatan-khusus/{id}/peserta', [\App\Http\Controllers\KegiatanKhususController::class, 'peserta'])->name('kegiatan-khusus.peserta');
