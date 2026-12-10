<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bendahara_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('guru_id')->nullable()->unique()->constrained('guru')->nullOnDelete();
            $table->string('username')->unique();
            $table->string('password')->nullable();
            $table->boolean('semua_instansi')->default(false);
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('versi_sesi')->default(1);
            $table->timestamps();
        });

        Schema::create('bendahara_departemen', function (Blueprint $table) {
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->cascadeOnDelete();
            $table->foreignUuid('departemen_id')->constrained('departemen')->cascadeOnDelete();
            $table->primary(['bendahara_account_id', 'departemen_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bendahara_departemen');
        Schema::dropIfExists('bendahara_accounts');
    }
};
