<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->string('tipe', 20)->default('tanggal')->after('id');
            $table->string('hari', 20)->nullable()->after('tanggal');
            $table->date('tanggal')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('hari_liburs', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'hari']);
        });
    }
};
