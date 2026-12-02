<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ponpes_pengaturan', function (Blueprint $table) {
            $table->string('nama_yayasan', 150)->nullable();
            $table->string('nama_kop', 150)->nullable();
            $table->text('alamat_kop')->nullable();
            $table->string('tempat', 100)->nullable();
            $table->string('no_telp', 50)->nullable();
            $table->string('website', 200)->nullable();
            $table->string('jabatan_penandatangan', 100)->nullable();
            $table->string('nip_penandatangan', 50)->nullable();
            $table->string('logo_yayasan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ponpes_pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'nama_yayasan', 'nama_kop', 'alamat_kop', 'tempat', 'no_telp', 'website',
                'jabatan_penandatangan', 'nip_penandatangan', 'logo_yayasan',
            ]);
        });
    }
};
