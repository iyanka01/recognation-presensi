<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RekapJamGuruController;

// Laporan & Rekapitulasi Presensi
Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
Route::get('laporan/print-siswa', [LaporanController::class, 'printSiswa'])->name('laporan.print_siswa');
Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

// Rekap Jumlah Jam Mengajar Guru (Jurnal & KBM)
Route::get('rekap-jam-guru', [RekapJamGuruController::class, 'index'])->name('rekap-jam-guru.index');
Route::get('rekap-jam-guru/print', [RekapJamGuruController::class, 'print'])->name('rekap-jam-guru.print');
Route::get('rekap-jam-guru/print/{guru_id}', [RekapJamGuruController::class, 'printDetail'])->name('rekap-jam-guru.print-detail');

// Laporan Kegiatan Khusus
Route::get('laporan-kegiatan', [\App\Http\Controllers\LaporanKegiatanController::class, 'index'])->name('laporan-kegiatan.index');
Route::get('laporan-kegiatan/print', [\App\Http\Controllers\LaporanKegiatanController::class, 'print'])->name('laporan-kegiatan.print');
Route::get('laporan-kegiatan/export-excel', [\App\Http\Controllers\LaporanKegiatanController::class, 'exportExcel'])->name('laporan-kegiatan.export-excel');
