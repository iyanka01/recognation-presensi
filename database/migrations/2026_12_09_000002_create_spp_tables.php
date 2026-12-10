<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spp_tarifs', function (Blueprint $table) {
            $table->foreignUuid('departemen_id')->primary()->constrained('departemen')->cascadeOnDelete();
            $table->unsignedInteger('nominal');
            $table->timestamps();
        });

        Schema::create('spp_tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->string('nama_siswa');
            $table->string('nis')->nullable();
            $table->string('kelas');
            $table->date('periode');
            $table->date('jatuh_tempo');
            $table->unsignedInteger('nominal');
            $table->timestamps();
            $table->unique(['siswa_id', 'periode']);
            $table->index(['departemen_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spp_tagihans');
        Schema::dropIfExists('spp_tarifs');
    }
};
