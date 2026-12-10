<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spp_keringanans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->date('periode');
            $table->boolean('bebas')->default(false);
            $table->unsignedInteger('potongan')->default(0);
            $table->string('alasan', 250);
            $table->timestamps();
            $table->unique(['departemen_id', 'siswa_id', 'periode']);
            $table->index(['departemen_id', 'periode']);
        });

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->unsignedInteger('nominal_awal')->nullable();
            $table->unsignedInteger('potongan')->default(0);
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('spp_tagihans')->where('potongan', '>', 0)->exists()) {
            throw new RuntimeException('Tagihan dengan keringanan sudah terbit.');
        }

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->dropColumn(['nominal_awal', 'potongan']);
        });
        Schema::dropIfExists('spp_keringanans');
    }
};
