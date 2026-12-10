<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spp_pembayarans', function (Blueprint $table) {
            $table->string('nomor_kuitansi')->nullable()->unique();
            $table->unsignedInteger('urutan_kuitansi')->nullable();
            $table->index(['departemen_id', 'tanggal_bayar', 'urutan_kuitansi'], 'spp_urutan_kuitansi');
        });
    }

    public function down(): void
    {
        Schema::table('spp_pembayarans', function (Blueprint $table) {
            $table->dropUnique(['nomor_kuitansi']);
            $table->dropIndex('spp_urutan_kuitansi');
            $table->dropColumn(['nomor_kuitansi', 'urutan_kuitansi']);
        });
    }
};
