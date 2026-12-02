<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_pricing_plans', function (Blueprint $table) {
            $table->string('price_label')->nullable()->after('description');
        });

        DB::table('cms_pricing_plans')
            ->whereRaw('LOWER(name) = ?', ['enterprise'])
            ->update(['price_label' => 'Custom']);
    }

    public function down(): void
    {
        Schema::table('cms_pricing_plans', function (Blueprint $table) {
            $table->dropColumn('price_label');
        });
    }
};
