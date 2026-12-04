<?php

use App\Http\Controllers\Pelanggaran\CatatanController;
use App\Http\Controllers\Pelanggaran\MasterController;
use Illuminate\Support\Facades\Route;

Route::prefix('pelanggaran')->name('pelanggaran.')->group(function () {
    Route::get('laporan', [CatatanController::class, 'laporan'])->name('laporan');
    Route::get('sanksi/{id}/surat', [CatatanController::class, 'surat'])->whereNumber('id')->name('surat');

    Route::get('master/{modul}', [MasterController::class, 'index'])->whereIn('modul', ['kategori', 'bentuk'])->name('master');
    Route::post('master/{modul}', [MasterController::class, 'store'])->whereIn('modul', ['kategori', 'bentuk'])->name('master.store');
    Route::put('master/{modul}/{id}', [MasterController::class, 'update'])->whereIn('modul', ['kategori', 'bentuk'])->whereNumber('id')->name('master.update');
    Route::delete('master/{modul}/{id}', [MasterController::class, 'destroy'])->whereIn('modul', ['kategori', 'bentuk'])->whereNumber('id')->name('master.destroy');

    Route::get('{modul}', [CatatanController::class, 'index'])->whereIn('modul', ['siswa', 'sanksi'])->name('catatan');
    Route::post('{modul}', [CatatanController::class, 'store'])->whereIn('modul', ['siswa', 'sanksi'])->name('catatan.store');
    Route::put('{modul}/{id}', [CatatanController::class, 'update'])->whereIn('modul', ['siswa', 'sanksi'])->whereNumber('id')->name('catatan.update');
    Route::delete('{modul}/{id}', [CatatanController::class, 'destroy'])->whereIn('modul', ['siswa', 'sanksi'])->whereNumber('id')->name('catatan.destroy');
});
