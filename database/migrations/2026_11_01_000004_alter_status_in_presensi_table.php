<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presensi MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Hadir'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('presensi', function (Blueprint $table) {
                $table->string('status', 50)->default('Hadir')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presensi MODIFY COLUMN status ENUM('Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa') NOT NULL DEFAULT 'Hadir'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('presensi', function (Blueprint $table) {
                $table->enum('status', ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'])->default('Hadir')->change();
            });
        }
    }
};
