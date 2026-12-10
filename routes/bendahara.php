<?php

use App\Http\Controllers\Bendahara\PortalController;
use App\Http\Controllers\Bendahara\PemasukanController;
use App\Http\Controllers\Bendahara\ReferensiController;
use App\Http\Controllers\Bendahara\DataMasterController;
use App\Http\Controllers\Bendahara\LaporanSppController;
use App\Http\Controllers\Bendahara\KeringananSppController;
use App\Http\Controllers\Bendahara\KasController;
use App\Http\Controllers\Bendahara\FormatPesanController;
use App\Http\Controllers\Bendahara\UangSakuController;
use App\Http\Controllers\Bendahara\PembayaranSppController;
use App\Http\Controllers\Bendahara\SppController;
use App\Http\Controllers\Bendahara\TagihanLainController;
use App\Http\Controllers\Bendahara\BukuTagihanController;
use App\Http\Controllers\Bendahara\VerifikasiSppController;
use App\Http\Middleware\AuthenticateBendahara;
use Illuminate\Support\Facades\Route;

Route::prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('login', [PortalController::class, 'loginForm'])->name('login');
    Route::post('login', [PortalController::class, 'login'])->middleware('throttle:login')->name('login.store');

    Route::middleware(AuthenticateBendahara::class)->group(function () {
        Route::get('/', [PortalController::class, 'index'])->name('dashboard');
        Route::get('referensi/{jenis}', [ReferensiController::class, 'index'])
            ->whereIn('jenis', array_keys(ReferensiController::JUDUL))->name('referensi');
        Route::post('referensi/{jenis}', [ReferensiController::class, 'store'])
            ->whereIn('jenis', array_keys(ReferensiController::JUDUL))->name('referensi.store');
        Route::get('pemasukan', [PemasukanController::class, 'index'])->name('pemasukan');
        Route::get('pemasukan/bayar', [PemasukanController::class, 'bayar'])->name('pemasukan.bayar');
        Route::post('pemasukan', [PemasukanController::class, 'store'])->name('pemasukan.store');
        Route::get('pemasukan/{id}/bukti', [PemasukanController::class, 'bukti'])->whereNumber('id')->name('pemasukan.bukti');
        Route::put('referensi/{jenis}/{id}', [ReferensiController::class, 'store'])
            ->whereIn('jenis', array_keys(ReferensiController::JUDUL))->whereNumber('id')->name('referensi.update');
        Route::delete('referensi/{jenis}/{id}', [ReferensiController::class, 'destroy'])
            ->whereIn('jenis', array_keys(ReferensiController::JUDUL))->whereNumber('id')->name('referensi.destroy');
        Route::get('data-master', [DataMasterController::class, 'index'])->name('data-master');
        Route::get('spp', [SppController::class, 'index'])->name('spp');
        Route::get('kas', [KasController::class, 'index'])->name('kas');
        Route::post('kas/saldo-awal', [KasController::class, 'saldoAwal'])->name('kas.saldo-awal');
        Route::get('pengeluaran', [KasController::class, 'pengeluaran'])->name('pengeluaran');
        Route::post('pengeluaran', [KasController::class, 'simpanPengeluaran'])->name('pengeluaran.store');
        Route::get('pengeluaran/{id}/kuitansi', [KasController::class, 'kuitansiPengeluaran'])->whereNumber('id')->name('pengeluaran.kuitansi');
        Route::get('pengeluaran/{id}/bukti', [KasController::class, 'buktiPengeluaran'])->whereNumber('id')->name('pengeluaran.bukti');
        Route::get('format-whatsapp', [FormatPesanController::class, 'index'])->name('format-pesan');
        Route::post('format-whatsapp', [FormatPesanController::class, 'store'])->name('format-pesan.store');
        Route::get('uang-saku', [UangSakuController::class, 'index'])->name('uang-saku');
        Route::post('uang-saku/mutasi', [UangSakuController::class, 'store'])->name('uang-saku.store');
        Route::get('uang-saku/pengajuan/{id}', [UangSakuController::class, 'proses'])->whereNumber('id')->name('uang-saku.proses');
        Route::get('uang-saku/pengajuan/{id}/bukti', [UangSakuController::class, 'bukti'])->whereNumber('id')->name('uang-saku.bukti');
        Route::patch('uang-saku/pengajuan/{id}', [UangSakuController::class, 'putuskan'])->whereNumber('id')->name('uang-saku.putuskan');
        Route::get('keringanan', [KeringananSppController::class, 'index'])->name('keringanan');
        Route::post('keringanan', [KeringananSppController::class, 'store'])->name('keringanan.store');
        Route::delete('keringanan/{id}', [KeringananSppController::class, 'destroy'])->whereNumber('id')->name('keringanan.destroy');
        Route::get('pengaturan/besar-pembayaran', [SppController::class, 'besarPembayaran'])->name('besar-pembayaran');
        Route::put('pengaturan/besar-pembayaran/{id}', [TagihanLainController::class, 'simpanNominal'])->whereNumber('id')->name('besar-pembayaran.iuran');
        Route::get('pengaturan/jenis-pembayaran', [TagihanLainController::class, 'jenisPembayaran'])->name('jenis-pembayaran');
        Route::get('tagihan-siswa', [BukuTagihanController::class, 'index'])->name('buku-tagihan');
        Route::get('tagihan-siswa/pratinjau', [BukuTagihanController::class, 'pratinjau'])->name('buku-tagihan.pratinjau');
        Route::post('tagihan-siswa/terbitkan', [BukuTagihanController::class, 'terbitkan'])->name('buku-tagihan.terbitkan');
        Route::get('tagihan-lain', [TagihanLainController::class, 'index'])->name('tagihan-lain');
        Route::post('tagihan-lain/jenis/spp', [TagihanLainController::class, 'daftarSpp'])->name('tagihan-lain.jenis-spp');
        Route::post('tagihan-lain/jenis', [TagihanLainController::class, 'simpanJenis'])->name('tagihan-lain.jenis');
        Route::put('tagihan-lain/jenis/{id}', [TagihanLainController::class, 'simpanJenis'])->whereNumber('id')->name('tagihan-lain.jenis-update');
        Route::delete('tagihan-lain/jenis/{id}', [TagihanLainController::class, 'hapusJenis'])->whereNumber('id')->name('tagihan-lain.jenis-hapus');
        Route::delete('tagihan-lain/jenis/spp', [TagihanLainController::class, 'hapusSpp'])->name('tagihan-lain.jenis-spp-hapus');
        Route::post('tagihan-lain/terbitkan', [TagihanLainController::class, 'terbitkan'])->name('tagihan-lain.terbitkan');
        Route::get('riwayat-transaksi', [LaporanSppController::class, 'riwayat'])->name('riwayat');
        Route::get('tunggakan', [LaporanSppController::class, 'tunggakan'])->name('tunggakan');
        Route::get('laporan/tagihan/{kelompok}', [LaporanSppController::class, 'tagihan'])
            ->whereIn('kelompok', ['per-siswa', 'per-kelas'])->name('laporan.tagihan');
        Route::get('laporan/penerimaan', [LaporanSppController::class, 'penerimaan'])->name('laporan');
        Route::get('laporan/penerimaan/excel', [LaporanSppController::class, 'excel'])->name('laporan.excel');
        Route::put('spp/tarif', [SppController::class, 'simpanTarif'])->name('spp.tarif');
        Route::post('spp/tagihan', [SppController::class, 'terbitkan'])->name('spp.terbitkan');
        Route::get('spp/tagihan/{id}/bayar', [PembayaranSppController::class, 'create'])->whereNumber('id')->name('spp.bayar');
        Route::post('spp/tagihan/{id}/bayar', [PembayaranSppController::class, 'store'])->whereNumber('id')->name('spp.bayar.store');
        Route::get('spp/kuitansi/{id}', [PembayaranSppController::class, 'kuitansi'])->whereNumber('id')->name('spp.kuitansi');
        Route::put('spp/rekening', [VerifikasiSppController::class, 'rekening'])->name('spp.rekening');
        Route::get('spp/verifikasi', [VerifikasiSppController::class, 'index'])->name('spp.verifikasi');
        Route::get('spp/verifikasi/{id}', [VerifikasiSppController::class, 'proses'])->whereNumber('id')->name('spp.proses');
        Route::get('spp/verifikasi/{id}/bukti', [VerifikasiSppController::class, 'bukti'])->whereNumber('id')->name('spp.bukti');
        Route::patch('spp/verifikasi/{id}', [VerifikasiSppController::class, 'putuskan'])->whereNumber('id')->name('spp.putuskan');
        Route::get('akun', [PortalController::class, 'akun'])->name('akun');
        Route::put('akun', [PortalController::class, 'update'])->middleware('throttle:10,1')->name('akun.update');
        Route::post('logout', [PortalController::class, 'logout'])->name('logout');
    });
});
