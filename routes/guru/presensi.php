<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\PendaftaranWajahController;
use App\Http\Controllers\Guru\PresensiController;

// Face Recognition (Absensi Wajah Guru)
Route::get('guru/rekap-kehadiran', [\App\Http\Controllers\Guru\RekapKehadiranController::class, 'index'])->name('guru.rekap-kehadiran.index');
Route::get('guru/presensi', [PresensiController::class, 'index'])->name('guru.presensi.index');
Route::get('face-scan', [PendaftaranWajahController::class, 'scan'])->name('guru.face-scan');
Route::get('face-descriptors', [PendaftaranWajahController::class, 'getDescriptors'])->name('guru.face-descriptors');
Route::post('face-process', [PresensiController::class, 'processFaceScan'])->name('guru.face-process');
Route::post('face-save', [PendaftaranWajahController::class, 'saveFaceDescriptor'])->name('guru.face-save');

// Absensi Manual Masuk/Pulang dari Dashboard
Route::post('absen-manual', [PresensiController::class, 'absenManual'])->name('guru.absen-manual');
