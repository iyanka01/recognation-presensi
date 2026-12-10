<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spp_tarifs', function (Blueprint $table) {
            $table->unsignedBigInteger('total_pembayaran')->nullable();
            $table->unsignedSmallInteger('jumlah_cicilan')->nullable();
            $table->date('mulai_tagihan')->nullable();
        });
        Schema::table('keuangan_pengeluarans', function (Blueprint $table) {
            $table->json('penerima')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('spp_tarifs', fn (Blueprint $table) => $table->dropColumn(['total_pembayaran', 'jumlah_cicilan', 'mulai_tagihan']));
        Schema::table('keuangan_pengeluarans', fn (Blueprint $table) => $table->dropColumn('penerima'));
    }
};
