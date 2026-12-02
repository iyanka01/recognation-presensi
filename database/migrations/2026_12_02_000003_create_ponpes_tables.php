<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ponpes_admins', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('ponpes_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('ponpes_anggota_kelas', function (Blueprint $table) {
            $table->foreignId('kelas_id')->constrained('ponpes_kelas')->cascadeOnDelete();
            $table->foreignUuid('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->primary(['kelas_id', 'siswa_id']);
        });

        Schema::create('ponpes_pengajar', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('guru_id')->nullable()->unique()->constrained('guru')->nullOnDelete();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('ponpes_mapel', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('ponpes_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('ponpes_kelas')->restrictOnDelete();
            $table->foreignId('pengajar_id')->constrained('ponpes_pengajar')->restrictOnDelete();
            $table->foreignId('mapel_id')->constrained('ponpes_mapel')->restrictOnDelete();
            $table->unsignedTinyInteger('hari');
            $table->time('mulai');
            $table->time('selesai');
            $table->date('berlaku_mulai');
            $table->date('berlaku_sampai')->nullable();
            $table->timestamps();
        });

        Schema::create('ponpes_sesi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('ponpes_jadwal')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('menit');
            $table->text('jurnal');
            $table->timestamps();
            $table->unique(['jadwal_id', 'tanggal']);
        });

        Schema::create('ponpes_presensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_id')->constrained('ponpes_sesi')->cascadeOnDelete();
            $table->foreignUuid('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->string('nama');
            $table->string('status', 10);
            $table->unique(['sesi_id', 'siswa_id']);
        });

        Schema::create('ponpes_pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('penandatangan')->nullable();
            $table->string('logo')->nullable();
        });

        Schema::create('ponpes_hari_libur', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->nullable()->unique();
            $table->unsignedTinyInteger('hari')->nullable()->unique();
            $table->string('keterangan');
        });
    }

    public function down(): void
    {
        foreach (['hari_libur', 'pengaturan', 'presensi', 'sesi', 'jadwal', 'mapel', 'pengajar', 'anggota_kelas', 'kelas', 'admins'] as $table) {
            Schema::dropIfExists('ponpes_'.$table);
        }
    }
};
