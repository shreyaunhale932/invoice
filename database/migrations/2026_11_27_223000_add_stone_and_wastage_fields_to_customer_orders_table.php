<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->decimal('wastage_percent', 6, 2)->default(0)->after('expected_net_weight');
            $table->decimal('wastage_weight', 12, 3)->default(0)->after('wastage_percent');
            $table->decimal('wastage_amount', 15, 2)->default(0)->after('wastage_weight');
            $table->decimal('stone_weight', 12, 3)->default(0)->after('wastage_amount');
            $table->integer('stone_pieces')->default(0)->after('stone_weight');
            $table->json('stone_details')->nullable()->after('specifications');
            $table->decimal('estimated_stone_charges', 15, 2)->default(0)->after('estimated_making_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->dropColumn([
                'wastage_percent',
                'wastage_weight',
                'wastage_amount',
                'stone_weight',
                'stone_pieces',
                'stone_details',
                'estimated_stone_charges',
            ]);
        });
    }
};
