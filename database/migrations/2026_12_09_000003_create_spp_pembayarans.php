<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spp_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->string('nama_petugas');
            $table->date('tanggal_bayar');
            $table->string('metode', 20);
            $table->string('referensi', 100)->nullable();
            $table->unsignedBigInteger('total');
            $table->timestamps();
        });

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->foreignId('spp_pembayaran_id')->nullable()->constrained('spp_pembayarans')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('spp_pembayaran_id');
        });
        Schema::dropIfExists('spp_pembayarans');
    }
};
