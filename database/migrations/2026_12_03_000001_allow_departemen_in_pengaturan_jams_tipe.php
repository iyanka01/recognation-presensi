<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_jams', function (Blueprint $table) {
            $table->enum('tipe', ['guru', 'kelas', 'departemen'])->default('kelas')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('pengaturan_jams')->where('tipe', 'departemen')->exists()) {
            throw new RuntimeException('Jadwal departemen masih tersimpan.');
        }

        Schema::table('pengaturan_jams', function (Blueprint $table) {
            $table->enum('tipe', ['guru', 'kelas'])->default('kelas')->change();
        });
    }
};
