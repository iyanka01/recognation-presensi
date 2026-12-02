<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiMapelController;
use App\Http\Controllers\GuruJadwalController;
use App\Http\Controllers\GuruIzinController;
use App\Http\Controllers\GuruInformasiController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\GuruPasswordController;
use App\Http\Controllers\Ponpes\Presensi\SesiGuruController;

/*
|--------------------------------------------------------------------------
| Guru Routes
|--------------------------------------------------------------------------
|
| Rute khusus portal guru (absensi mapel, jadwal mengajar, pengajuan izin,
| pengumuman guru, face recognition, absensi masuk/pulang, dan ganti password).
|
*/

Route::middleware('auth:guru')->group(function () {
    Route::post('guru/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('guru.logout');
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

    // Pengajuan Izin / Sakit / Dinas / Cuti Mandiri Guru
    Route::get('guru/izin', [GuruIzinController::class, 'index'])->name('guru.izin.index');
    Route::post('guru/izin', [GuruIzinController::class, 'store'])->name('guru.izin.store');

    // Informasi / Pengumuman Sekolah untuk Guru
    Route::get('guru/informasi', [GuruInformasiController::class, 'index'])->name('guru.informasi.index');
    Route::get('guru/informasi/{id}', [GuruInformasiController::class, 'show'])->name('guru.informasi.show');

    // Absen Kegiatan Khusus (Khusus Siswa yang discan oleh Guru)
    Route::get('guru/kegiatan', [\App\Http\Controllers\GuruKegiatanController::class, 'index'])->name('guru.kegiatan.index');

    // Face Recognition (Absensi Wajah Guru)
    Route::get('face-scan', [FaceRecognitionController::class, 'scan'])->name('guru.face-scan');
    Route::get('face-descriptors', [FaceRecognitionController::class, 'getDescriptors'])->name('guru.face-descriptors');
    Route::post('face-process', [FaceRecognitionController::class, 'processFaceScan'])->name('guru.face-process');
    Route::post('face-save', [FaceRecognitionController::class, 'saveFaceDescriptor'])->name('guru.face-save');

    // Absensi Manual Masuk/Pulang dari Dashboard
    Route::post('absen-manual', [FaceRecognitionController::class, 'absenManual'])->name('guru.absen-manual');

    // Ubah Password Akun Guru
    Route::get('guru/password', [GuruPasswordController::class, 'index'])->name('guru.password');
    Route::put('guru/password', [GuruPasswordController::class, 'update'])->name('guru.password.update');

    // Pengaturan Akun Guru (Layar Baru: Foto Profil, Data Pribadi, Tanggal Lahir, Password)
    Route::get('guru/akun', [\App\Http\Controllers\GuruAkunController::class, 'index'])->name('guru.akun');
    Route::put('guru/akun/profil', [\App\Http\Controllers\GuruAkunController::class, 'updateProfil'])->name('guru.akun.profil');
    Route::post('guru/akun/foto', [\App\Http\Controllers\GuruAkunController::class, 'updateFoto'])->name('guru.akun.foto');
});
