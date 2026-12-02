<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departemen_guru', function (Blueprint $table) {
            $table->uuid('departemen_id');
            $table->uuid('guru_id');
            $table->timestamps();

            $table->primary(['departemen_id', 'guru_id']);
        });

        // Migrasi data lama dari kolom guru.departemen_id ke tabel pivot
        if (Schema::hasColumn('guru', 'departemen_id')) {
            $gurus = DB::table('guru')->whereNotNull('departemen_id')->select('id', 'departemen_id')->get();
            $now = now();
            foreach ($gurus as $g) {
                DB::table('departemen_guru')->insertOrIgnore([
                    'departemen_id' => $g->departemen_id,
                    'guru_id'       => $g->id,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('departemen_guru');
    }
};
