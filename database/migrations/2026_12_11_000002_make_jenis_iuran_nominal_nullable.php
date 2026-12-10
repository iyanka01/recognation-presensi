<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_iurans', function (Blueprint $table) {
            $table->unsignedInteger('nominal')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('jenis_iurans')->whereNull('nominal')->exists()) {
            throw new RuntimeException('Ada jenis pembayaran yang tarifnya belum diatur.');
        }
        Schema::table('jenis_iurans', function (Blueprint $table) {
            $table->unsignedInteger('nominal')->nullable(false)->change();
        });
    }
};
