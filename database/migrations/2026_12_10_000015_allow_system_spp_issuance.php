<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->unsignedBigInteger('bendahara_account_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('spp_tagihans')->whereNull('bendahara_account_id')->exists()) {
            throw new RuntimeException('Tagihan otomatis sudah tercatat dan memerlukan kolom bendahara yang opsional.');
        }

        Schema::table('spp_tagihans', function (Blueprint $table) {
            $table->unsignedBigInteger('bendahara_account_id')->nullable(false)->change();
        });
    }
};
