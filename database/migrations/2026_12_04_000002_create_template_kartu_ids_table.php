<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_kartu_ids', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('gambar');
            $table->unique(['departemen_id', 'nama']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_kartu_ids');
    }
};
