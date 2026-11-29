<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Upgrade remaining monetary/price columns to decimal(15, 2).
     */
    public function up(): void
    {
        $nullableColumns = [
            'diamond_details' => ['diamond_final_price'],
            'item_diamond_details' => ['diamond_final_price'],
            'item_product_data' => ['final_price', 'sale_price'],
            'item_product_stones' => ['stone_final_price'],
            'packet_masters' => ['rate_retail', 'rate_wholesale', 'cost'],
            'product_packets' => ['rate'],
            'product_stones' => ['stone_final_price'],
            'retail_purchase_packet_items' => ['rate'],
            'sell_packet_items' => ['rate'],
        ];

        $requiredColumns = [
            'expenses' => ['amount'],
            'payment_transactions' => ['amount'],
        ];

        $defaultZeroColumns = [
            'accounts' => ['opening_balance'],
            'customer_orders' => [
                'estimated_rate', 'estimated_making_charges', 'estimated_other_charges',
                'estimated_total_amount', 'advance_amount',
            ],
            'item_product_data' => ['making_final_amount'],
            'journal_entry_lines' => ['debit', 'credit'],
            'karigars' => ['opening_amount_balance'],
            'karigar_assignments' => ['making_charge_rate'],
            'karigar_receipts' => ['final_making_charges', 'other_charges', 'total_making_charges'],
            'product_packets' => ['amount'],
            'retail_purchases' => [
                'discount_amount', 'cgst_amount', 'sgst_amount', 'igst_amount',
                'other_charges', 'grand_total', 'paid_metal_amount', 'paid_amount',
                'metal_rate', 'metal_paid_amount', 'gold_payment_rate',
                'gold_payment_amount', 'remaining_metal_amount',
            ],
            'retail_purchase_items' => [
                'purchase_rate', 'metal_amount', 'making_price', 'making_final_amount',
                'stone_amount', 'packet_amount', 'diamond_amount', 'discount_amount',
                'gst_amount', 'total_amount',
            ],
            'retail_purchase_packet_items' => ['amount'],
            'retail_purchase_payments' => ['equivalent_amount', 'amount'],
            'sell_diamond_items' => ['price_per_carat', 'diamond_final_price'],
            'sell_exchange_diamonds' => ['rate', 'amount'],
            'sell_exchange_items' => ['wanted_amt', 'rate', 'amount'],
            'sell_invoices' => [
                'cgst_amount', 'igst_amount', 'sgst_amount', 'gold_total_amount',
                'silver_total_amount', 'stone_total_amount', 'total_making_charge',
                'total_wastage_charge', 'wastage_discount_amount', 'making_discount_percent',
                'making_discount_amount', 'total_diamond_stone_packet',
                'diamond_discount_percent', 'diamond_discount_amount', 'diamond_total_amount',
                'making_charge', 'other_charge', 'other_tax_amount', 'total_amount_non_tax',
                'final_amount', 'discount_amount', 'cash_received', 'online_received',
                'bank_received', 'card_received', 'total_received', 'taxable_amount',
                'total_exchange_amount', 'remaining_amount', 'amount_left',
            ],
            'sell_invoice_items' => [
                'final_price', 'return_amount', 'gst_amount', 'metal_rate',
                'gold_amount', 'diamond_amount', 'stone_amount', 'packet_amount',
                'making_charges', 'other_charges', 'total_amount',
            ],
            'sell_invoice_payments' => ['amount'],
            'sell_packet_items' => ['amount'],
            'sell_stone_items' => ['stone_price', 'stone_final_price'],
            'wholesale_stock_batches' => ['purchase_rate', 'making_price', 'sale_price'],
        ];

        $this->alterColumns($nullableColumns, true, false);
        $this->alterColumns($requiredColumns, false, false);
        $this->alterColumns($defaultZeroColumns, false, true);
    }

    public function down(): void
    {
        // Non-destructive rollback: keep 15,2 precision to avoid truncating existing monetary values.
    }

    private function alterColumns(array $tableColumns, bool $nullable, bool $defaultZero): void
    {
        foreach ($tableColumns as $tableName => $columns) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $existing = array_filter($columns, fn (string $col) => Schema::hasColumn($tableName, $col));
            if (empty($existing)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($existing, $nullable, $defaultZero) {
                foreach ($existing as $column) {
                    $colDef = $table->decimal($column, 15, 2);
                    if ($nullable) {
                        $colDef->nullable()->default(null);
                    } elseif ($defaultZero) {
                        $colDef->default(0);
                    }
                    $colDef->change();
                }
            });
        }
    }
};
