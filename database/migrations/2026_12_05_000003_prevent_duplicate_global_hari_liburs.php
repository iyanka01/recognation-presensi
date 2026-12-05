<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->date('tanggal_global')
                ->virtualAs('CASE WHEN departemen_id IS NULL THEN tanggal ELSE NULL END')
                ->nullable()->unique();
            $table->string('hari_global', 20)
                ->virtualAs('CASE WHEN departemen_id IS NULL THEN hari ELSE NULL END')
                ->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropUnique(['tanggal_global']);
            $table->dropUnique(['hari_global']);
            $table->dropColumn(['tanggal_global', 'hari_global']);
        });
    }
};
