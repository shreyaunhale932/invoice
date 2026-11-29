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
        if (Schema::hasTable('admins') && !Schema::hasColumn('admins', 'is_profile_completed')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->boolean('is_profile_completed')->default(false)->after('verification_status');
            });

            // Mark existing admins that already have city and state filled as profile completed
            DB::table('admins')
                ->whereNotNull('city')
                ->where('city', '!=', '')
                ->whereNotNull('state')
                ->where('state', '!=', '')
                ->update(['is_profile_completed' => true]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'is_profile_completed')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropColumn('is_profile_completed');
            });
        }
    }
};
