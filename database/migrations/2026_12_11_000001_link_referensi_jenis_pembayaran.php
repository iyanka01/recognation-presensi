<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->string('spp_kode_rekening', 24)->nullable();
            $table->string('spp_kode_sumber_dana', 24)->nullable();
        });
        Schema::table('jenis_iurans', function (Blueprint $table) {
            $table->string('kode_rekening', 24)->nullable();
            $table->string('kode_sumber_dana', 24)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('jenis_iurans', fn (Blueprint $table) => $table->dropColumn(['kode_rekening', 'kode_sumber_dana']));
        Schema::table('departemen', fn (Blueprint $table) => $table->dropColumn(['spp_kode_rekening', 'spp_kode_sumber_dana']));
    }
};
