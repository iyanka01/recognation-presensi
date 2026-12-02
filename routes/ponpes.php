<?php

use App\Http\Controllers\Ponpes\Akun\AuthController;
use App\Http\Controllers\Ponpes\Dashboard\DashboardController;
use App\Http\Controllers\Ponpes\Jadwal\JadwalController;
use App\Http\Controllers\Ponpes\Kelas\KelasController;
use App\Http\Controllers\Ponpes\Laporan\LaporanController;
use App\Http\Controllers\Ponpes\Mapel\MapelController;
use App\Http\Controllers\Ponpes\Pengajar\PengajarController;
use App\Http\Controllers\Ponpes\Pengaturan\PengaturanController;
use App\Http\Middleware\AuthenticatePonpes;
use Illuminate\Support\Facades\Route;

Route::prefix('ponpes')->name('ponpes.')->group(function () {
    Route::get('login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');

    Route::middleware(AuthenticatePonpes::class)->group(function () {
        Route::get('/', fn () => redirect()->route('ponpes.dashboard'));
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('akun', [AuthController::class, 'passwordForm'])->name('akun.index');
        Route::put('akun', [AuthController::class, 'updatePassword'])->name('akun.update');

        Route::get('data-kelas', [KelasController::class, 'data'])->name('kelas.data');
        Route::resource('kelas', KelasController::class)->only(['index', 'store', 'update'])->parameters(['kelas' => 'kelas']);
        Route::post('kelas/{kelas}/anggota', [KelasController::class, 'add'])->whereNumber('kelas')->name('kelas.anggota.store');
        Route::post('kelas/{kelas}/anggota/bulk', [KelasController::class, 'addMany'])->whereNumber('kelas')->name('kelas.anggota.bulk');
        Route::delete('kelas/{kelas}/anggota/{siswa}', [KelasController::class, 'remove'])
            ->whereNumber('kelas')->whereUuid('siswa')->name('kelas.anggota.destroy');
        Route::resource('pengajar', PengajarController::class)->only(['index', 'store', 'destroy'])->parameters(['pengajar' => 'pengajar']);
        Route::resource('mapel', MapelController::class)->only(['index', 'store', 'update'])->parameters(['mapel' => 'mapel']);
        Route::resource('jadwal', JadwalController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['jadwal' => 'jadwal']);
        Route::get('laporan', LaporanController::class)->name('laporan');
        Route::get('rekap-jam-mengajar', [LaporanController::class, 'jamMengajar'])->name('rekap-jam');
        Route::get('presensi', [LaporanController::class, 'presensi'])->name('presensi');
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::put('pengaturan/tampilan-login', [PengaturanController::class, 'updateLogin'])->name('pengaturan.login');
        Route::put('pengaturan/kop-surat', [PengaturanController::class, 'updateKop'])->name('pengaturan.kop');
        Route::post('hari-libur', [PengaturanController::class, 'tambahLibur'])->name('libur.store');
        Route::delete('hari-libur/{libur}', [PengaturanController::class, 'hapusLibur'])->whereNumber('libur')->name('libur.destroy');
    });
});

