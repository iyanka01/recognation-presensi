<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_users', 'role')) {
                $table->string('role', 20)->default('pusat')->after('password');
            }
            if (!Schema::hasColumn('admin_users', 'departemen_id')) {
                $table->uuid('departemen_id')->nullable()->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            if (Schema::hasColumn('admin_users', 'departemen_id')) {
                $table->dropColumn('departemen_id');
            }
        });
    }
};
