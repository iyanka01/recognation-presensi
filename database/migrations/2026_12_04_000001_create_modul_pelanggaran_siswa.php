<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kategori_pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150)->unique();
            $table->timestamps();
        });

        Schema::create('bentuk_pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_pelanggaran')->restrictOnDelete();
            $table->string('nama', 150);
            $table->unsignedSmallInteger('bobot');
            $table->unique(['kategori_id', 'nama']);
            $table->timestamps();
        });

        foreach (['pelanggaran_siswa', 'sanksi_pelanggaran'] as $nama) {
            Schema::create($nama, function (Blueprint $table) use ($nama) {
                $table->id();
                $table->foreignUuid('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
                $table->foreignUuid('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
                $table->foreignUuid('departemen_id')->nullable()->constrained('departemen')->nullOnDelete();
                $table->string('nama_siswa');
                $table->string('nama_kelas');
                $table->string('diinput_oleh');
                $table->date('tanggal');
                $table->index(['departemen_id', 'kelas_id', 'tanggal']);
                if ($nama === 'pelanggaran_siswa') {
                    $table->foreignId('bentuk_id')->constrained('bentuk_pelanggaran')->restrictOnDelete();
                    $table->string('nama_bentuk', 150);
                    $table->unsignedSmallInteger('bobot');
                } else {
                    $table->string('surat');
                }
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sanksi_pelanggaran');
        Schema::dropIfExists('pelanggaran_siswa');
        Schema::dropIfExists('bentuk_pelanggaran');
        Schema::dropIfExists('kategori_pelanggaran');
    }
};
