<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ponpes_sesi', function (Blueprint $table) {
            $table->unsignedSmallInteger('menit')->nullable()->change();
            $table->unsignedTinyInteger('jumlah_jam')->nullable();
            $table->string('keterangan_pembelajaran', 500)->nullable();
            $table->string('materi_selanjutnya', 500)->nullable();
        });

        Schema::table('ponpes_presensi', function (Blueprint $table) {
            $table->string('keterangan', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ponpes_presensi', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });

        DB::table('ponpes_sesi')->whereNull('menit')->update(['menit' => 0]);
        Schema::table('ponpes_sesi', function (Blueprint $table) {
            $table->dropColumn(['jumlah_jam', 'keterangan_pembelajaran', 'materi_selanjutnya']);
            $table->unsignedSmallInteger('menit')->change();
        });
    }
};
