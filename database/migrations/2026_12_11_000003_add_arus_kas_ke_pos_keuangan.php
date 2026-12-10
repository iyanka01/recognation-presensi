<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keuangan_referensis', fn (Blueprint $table) => $table->string('arus_kas', 12)->nullable());
    }

    public function down(): void
    {
        Schema::table('keuangan_referensis', fn (Blueprint $table) => $table->dropColumn('arus_kas'));
    }
};
