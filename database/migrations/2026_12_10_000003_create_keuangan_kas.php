<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_saldo_awals', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->string('sumber', 12);
            $table->unsignedBigInteger('nominal');
            $table->unique(['departemen_id', 'sumber']);
            $table->timestamps();
        });
        Schema::create('keuangan_pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->date('tanggal');
            $table->string('sumber', 12);
            $table->string('kategori', 80);
            $table->string('keterangan', 255);
            $table->unsignedBigInteger('nominal');
            $table->uuid('request_id')->unique();
            $table->index(['departemen_id', 'tanggal']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('keuangan_pengeluarans')->exists()
            || \Illuminate\Support\Facades\DB::table('keuangan_saldo_awals')->exists()) {
            throw new RuntimeException('Data kas dan pengeluaran sudah tercatat.');
        }
        Schema::dropIfExists('keuangan_pengeluarans');
        Schema::dropIfExists('keuangan_saldo_awals');
    }
};
