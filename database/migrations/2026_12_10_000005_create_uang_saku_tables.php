<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uang_saku_rekenings', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->unsignedBigInteger('saldo')->default(0);
            $table->unique(['siswa_id', 'departemen_id']);
            $table->timestamps();
        });

        Schema::create('uang_saku_mutasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uang_saku_rekening_id')->constrained('uang_saku_rekenings')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->constrained('bendahara_accounts')->restrictOnDelete();
            $table->uuid('request_id')->unique();
            $table->string('jenis', 10);
            $table->unsignedBigInteger('nominal');
            $table->unsignedBigInteger('saldo_setelah');
            $table->string('keterangan', 255);
            $table->timestamps();
        });

        Schema::create('uang_saku_pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uang_saku_rekening_id')->constrained('uang_saku_rekenings')->restrictOnDelete();
            $table->foreignId('uang_saku_mutasi_id')->nullable()->unique()->constrained('uang_saku_mutasis')->restrictOnDelete();
            $table->foreignId('bendahara_account_id')->nullable()->constrained('bendahara_accounts')->restrictOnDelete();
            $table->uuid('request_id')->unique();
            $table->unsignedBigInteger('nominal');
            $table->date('tanggal_transfer');
            $table->string('bukti');
            $table->string('status', 16)->default('menunggu');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('uang_saku_mutasis')->exists()
            || \Illuminate\Support\Facades\DB::table('uang_saku_pengajuans')->exists()) {
            throw new RuntimeException('Data uang saku sudah tercatat.');
        }

        Schema::dropIfExists('uang_saku_pengajuans');
        Schema::dropIfExists('uang_saku_mutasis');
        Schema::dropIfExists('uang_saku_rekenings');
    }
};
