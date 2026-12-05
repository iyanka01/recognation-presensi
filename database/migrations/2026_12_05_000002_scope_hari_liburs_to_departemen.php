<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->foreignUuid('departemen_id')->nullable()->constrained('departemen')->cascadeOnDelete();
            $table->boolean('perlu_ditinjau')->default(false);
        });
        DB::table('hari_liburs')->update(['perlu_ditinjau' => true]);

        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropUnique(['tanggal']);
            $table->unique(['departemen_id', 'tanggal']);
            $table->unique(['departemen_id', 'hari']);
        });
        Schema::table('presensi', function (Blueprint $table) {
            $table->uuid('departemen_absen_id')->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('hari_liburs')->whereNotNull('departemen_id')->exists()) {
            throw new RuntimeException('Kalender per departemen sudah berisi data dan tidak dapat dikembalikan ke kalender global.');
        }
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropForeign(['departemen_id']);
        });
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropUnique(['departemen_id', 'tanggal']);
            $table->dropUnique(['departemen_id', 'hari']);
            $table->unique('tanggal');
        });
        Schema::table('presensi', function (Blueprint $table) {
            $table->dropColumn('departemen_absen_id');
        });
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropColumn(['departemen_id', 'perlu_ditinjau']);
        });
    }
};
