<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->string('spp_bank', 80)->nullable();
            $table->string('spp_nomor_rekening', 40)->nullable();
            $table->string('spp_nama_pemilik', 100)->nullable();
        });

        Schema::create('spp_pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->nullable()->constrained('bendahara_accounts')->restrictOnDelete();
            $table->foreignId('spp_pembayaran_id')->nullable()->unique()->constrained('spp_pembayarans')->restrictOnDelete();
            $table->string('nama_siswa');
            $table->date('tanggal_transfer');
            $table->string('bukti');
            $table->unsignedBigInteger('total');
            $table->string('status', 20)->default('menunggu');
            $table->string('catatan', 500)->nullable();
            $table->timestamps();
            $table->index(['departemen_id', 'status']);
        });

        Schema::create('spp_pengajuan_tagihan', function (Blueprint $table) {
            $table->foreignId('spp_pengajuan_id')->constrained('spp_pengajuans')->restrictOnDelete();
            $table->foreignId('spp_tagihan_id')->constrained('spp_tagihans')->restrictOnDelete();
            $table->primary(['spp_pengajuan_id', 'spp_tagihan_id']);
        });

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->foreignId('spp_pengajuan_id')->nullable()->constrained('spp_pengajuans')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('spp_pengajuan_id');
        });
        Schema::dropIfExists('spp_pengajuan_tagihan');
        Schema::dropIfExists('spp_pengajuans');
        Schema::table('departemen', function (Blueprint $table) {
            $table->dropColumn(['spp_bank', 'spp_nomor_rekening', 'spp_nama_pemilik']);
        });
    }
};
