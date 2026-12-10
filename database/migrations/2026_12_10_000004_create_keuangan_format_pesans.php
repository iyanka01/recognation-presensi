<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_format_pesans', function (Blueprint $table) {
            $table->foreignUuid('departemen_id')->constrained('departemen')->cascadeOnDelete();
            $table->string('jenis', 24);
            $table->text('pesan');
            $table->primary(['departemen_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_format_pesans');
    }
};
