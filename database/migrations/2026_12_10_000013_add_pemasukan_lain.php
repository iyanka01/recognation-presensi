<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spp_pembayarans', function (Blueprint $table) {
            $table->string('jenis_pemasukan', 20)->default('iuran');
            $table->string('keterangan', 255)->nullable();
            $table->string('kode_rekening', 24)->nullable();
            $table->string('kode_sumber_dana', 24)->nullable();
            $table->string('bukti')->nullable();
            $table->uuid('request_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('spp_pembayarans', function (Blueprint $table) {
            $table->dropUnique(['request_id']);
            $table->dropColumn(['jenis_pemasukan', 'keterangan', 'kode_rekening', 'kode_sumber_dana', 'bukti', 'request_id']);
        });
    }
};
