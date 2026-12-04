<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruIzinController;
use App\Http\Controllers\GuruInformasiController;

// Pengajuan Izin / Sakit / Dinas / Cuti Mandiri Guru
Route::get('guru/izin', [GuruIzinController::class, 'index'])->name('guru.izin.index');
Route::post('guru/izin', [GuruIzinController::class, 'store'])->name('guru.izin.store');

// Informasi / Pengumuman Sekolah untuk Guru
Route::get('guru/informasi', [GuruInformasiController::class, 'index'])->name('guru.informasi.index');
Route::get('guru/informasi/{id}', [GuruInformasiController::class, 'show'])->name('guru.informasi.show');

// Absen Kegiatan Khusus (Khusus Siswa yang discan oleh Guru)
Route::get('guru/kegiatan', [\App\Http\Controllers\GuruKegiatanController::class, 'index'])->name('guru.kegiatan.index');
