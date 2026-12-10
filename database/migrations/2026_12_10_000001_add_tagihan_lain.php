<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_iurans', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('departemen_id')->constrained('departemen')->restrictOnDelete();
            $table->string('nama', 120);
            $table->unsignedInteger('nominal');
            $table->timestamps();
            $table->unique(['departemen_id', 'nama']);
        });

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->foreignId('jenis_iuran_id')->nullable()->constrained('jenis_iurans')->restrictOnDelete();
            $table->string('nama_iuran', 120)->nullable();
            $table->unsignedBigInteger('kunci_jenis_iuran')->virtualAs('COALESCE(jenis_iuran_id, 0)');
            $table->unique(['siswa_id', 'periode', 'kunci_jenis_iuran'], 'tagihan_siswa_periode_jenis_unique');
            $table->unique(['siswa_id', 'jenis_iuran_id'], 'tagihan_siswa_iuran_unique');
        });
        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->dropUnique(['siswa_id', 'periode']);
        });
    }

    public function down(): void
    {
        if (DB::table('spp_tagihans')->whereNotNull('jenis_iuran_id')->exists()) {
            throw new RuntimeException('Tagihan lain sudah terbit. Data tagihan harus dipertahankan.');
        }
        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->unique(['siswa_id', 'periode']);
            $table->dropUnique('tagihan_siswa_periode_jenis_unique');
            $table->dropUnique('tagihan_siswa_iuran_unique');
            $table->dropConstrainedForeignId('jenis_iuran_id');
            $table->dropColumn(['kunci_jenis_iuran', 'nama_iuran']);
        });
        Schema::dropIfExists('jenis_iurans');
    }
};
