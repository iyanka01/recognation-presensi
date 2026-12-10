<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\CetakKartuController;
use App\Http\Controllers\TemplateKartuIdController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JadwalController;

// Rute Khusus Admin Pusat
Route::middleware('pusat')->group(function () {
    Route::post('manajemen-akun/bendahara', [\App\Http\Controllers\Bendahara\ManajemenController::class, 'store'])->name('manajemen-akun.bendahara.store');
    Route::put('manajemen-akun/bendahara/{akun}', [\App\Http\Controllers\Bendahara\ManajemenController::class, 'update'])->name('manajemen-akun.bendahara.update');
    // Manajemen Akun Admin (Pusat vs Departemen)
    Route::resource('manajemen-akun', \App\Http\Controllers\ManajemenAkunController::class)
        ->parameters(['manajemen-akun' => 'manajemenAkun'])
        ->except(['create', 'show', 'edit']);

    // Master Departemen / Instansi
    Route::resource('departemen', \App\Http\Controllers\DepartemenController::class)->parameters(['departemen' => 'departemen'])->except(['create', 'show']);

    // Master Tahun Ajaran
    Route::resource('tahun-ajaran', \App\Http\Controllers\TahunAjaranController::class)->except(['create', 'show']);
});

// Master Jabatan Pegawai (Guru / Staff)
Route::resource('jabatan', \App\Http\Controllers\JabatanController::class)->except(['create', 'show']);

// Master Kelas
Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas'])->except(['create', 'show']);

// Master Siswa
Route::post('siswa/bulk-delete', [SiswaController::class, 'bulkDestroy'])->name('siswa.bulkDestroy');
Route::get('siswa/{id}/id-card', [SiswaController::class, 'printIdCard'])->name('siswa.id-card');
Route::post('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
Route::get('siswa/download-template', [SiswaController::class, 'downloadTemplate'])->name('siswa.downloadTemplate');
Route::resource('siswa', SiswaController::class)->whereUuid('siswa')->except(['show', 'index']);

// Master Guru
Route::post('guru/bulk-delete', [GuruController::class, 'bulkDestroy'])->name('guru.bulkDestroy');
Route::get('guru/{id}/id-card', [GuruController::class, 'printIdCard'])->name('guru.id-card');
Route::post('guru/{id}/reset-face', [GuruController::class, 'resetFace'])->name('guru.reset-face');
Route::post('guru/{id}/reset-device', [GuruController::class, 'resetDevice'])->name('guru.reset-device');
Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
Route::get('guru/download-template', [GuruController::class, 'downloadTemplate'])->name('guru.downloadTemplate');
Route::resource('guru', GuruController::class)->whereUuid('guru')->except(['show']);

// Cetak Kartu ID
Route::get('cetak-kartu', [CetakKartuController::class, 'index'])->name('cetak-kartu.index');
Route::get('cetak-kartu/get-siswa/{kelas_id}', [CetakKartuController::class, 'getSiswa'])->name('cetak-kartu.getSiswa');
Route::post('cetak-kartu/print', [CetakKartuController::class, 'print'])->name('cetak-kartu.print');
Route::post('cetak-kartu/template', [TemplateKartuIdController::class, 'store'])->name('cetak-kartu.template.store');
Route::get('cetak-kartu/template/{id}/gambar', [TemplateKartuIdController::class, 'gambar'])
    ->whereNumber('id')->name('cetak-kartu.template.gambar');
Route::get('cetak-kartu/template/{id}/preview', [TemplateKartuIdController::class, 'preview'])
    ->whereNumber('id')->name('cetak-kartu.template.preview');

// Mata Pelajaran
Route::resource('mapel', MapelController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->parameters(['mapel' => 'mapel']);

// Jadwal Pelajaran
Route::get('jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::post('jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::put('jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::delete('jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
