<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keuangan_pengeluarans', function (Blueprint $table) {
            $table->string('nomor_kuitansi')->nullable()->unique();
            $table->unsignedInteger('urutan_kuitansi')->nullable();
            $table->string('kode_rekening', 24)->nullable();
            $table->string('kode_sumber_dana', 24)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('keuangan_pengeluarans', function (Blueprint $table) {
            $table->dropUnique(['nomor_kuitansi']);
            $table->dropColumn(['nomor_kuitansi', 'urutan_kuitansi', 'kode_rekening', 'kode_sumber_dana']);
        });
    }
};
