<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_referensis', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->cascadeOnDelete();
            $table->string('jenis', 20);
            $table->string('kode', 24);
            $table->string('nama', 120);
            $table->date('mulai')->nullable();
            $table->date('selesai')->nullable();
            $table->timestamps();
            $table->unique(['departemen_id', 'jenis', 'kode'], 'keuangan_referensi_kode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_referensis');
    }
};
