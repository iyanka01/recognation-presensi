<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiMapelController;
use App\Http\Controllers\GuruJadwalController;
use App\Http\Controllers\Guru\PelanggaranController;
use App\Http\Controllers\Ponpes\Presensi\SesiGuruController;

// Absensi Mata Pelajaran
Route::get('absensi-mapel', [AbsensiMapelController::class, 'index'])->name('absensi-mapel.index');
Route::get('absensi-mapel/{id}', [AbsensiMapelController::class, 'show'])
    ->whereUuid('id')->name('absensi-mapel.show');
Route::post('absensi-mapel/{id}', [AbsensiMapelController::class, 'store'])
    ->whereUuid('id')->name('absensi-mapel.store');
Route::get('absensi-mapel/{jadwal}', [SesiGuruController::class, 'edit'])
    ->whereNumber('jadwal')->name('guru.ponpes.edit');
Route::post('absensi-mapel/{jadwal}', [SesiGuruController::class, 'update'])
    ->whereNumber('jadwal')->name('guru.ponpes.update');

// Jadwal Mengajar Lengkap Guru
Route::get('guru/jadwal', [GuruJadwalController::class, 'index'])->name('guru.jadwal.index');

Route::get('guru/pelanggaran', [PelanggaranController::class, 'index'])->name('guru.pelanggaran.index');
Route::post('guru/pelanggaran', [PelanggaranController::class, 'store'])->name('guru.pelanggaran.store');
