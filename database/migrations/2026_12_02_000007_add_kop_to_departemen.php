<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->string('nama_kop')->nullable();
            $table->string('yayasan_kop')->nullable();
            $table->string('website_kop')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->dropColumn(['nama_kop', 'yayasan_kop', 'website_kop']);
        });
    }
};
