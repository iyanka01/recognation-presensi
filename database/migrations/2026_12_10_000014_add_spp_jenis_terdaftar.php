<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departemen', fn (Blueprint $table) => $table->boolean('spp_jenis_terdaftar')->default(false));
    }

    public function down(): void
    {
        Schema::table('departemen', fn (Blueprint $table) => $table->dropColumn('spp_jenis_terdaftar'));
    }
};
