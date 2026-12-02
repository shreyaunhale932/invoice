<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\AdminSubscription;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPayment;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TenantService
{
    /**
     * Create a new database for the tenant admin and run migrations.
     *
     * @return string The created database name
     *
     * @throws Exception
     */
    public function createTenant(Admin $admin)
    {
        $dbName = 'invoice_admin_'.$admin->id;

        Log::info("Starting tenant creation for admin: {$admin->id}, database: {$dbName}");

        try {
            // 1. Create the database
            DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");
            Log::info("Database created successfully: {$dbName}");

            // 2. Switch to the new database
            DatabaseSwitcher::switch($dbName);
            Log::info("Switched connection to: {$dbName}");

            // 3. Run migrations on the new database
            // Explicitly set the connection to 'mysql' which we just redirected
            $exitCode = Artisan::call('migrate:fresh', [
                '--force' => true,
                '--database' => 'mysql',
                '--seed' => true,
            ]);

            $output = Artisan::output();

            Log::info("Migrations completed for tenant: {$dbName}", [
                'exit_code' => $exitCode,
                'output' => $output,
            ]);

            if ($exitCode !== 0) {
                throw new Exception("Migration failed for tenant {$dbName}. Output: ".$output);
            }

            // Update default firm name to company name if available
            if (!empty($admin->company)) {
                \App\Models\Firm::where('name', 'Default Firm')->update(['name' => $admin->company]);
                Log::info("Updated default firm name to company name: {$admin->company} for database: {$dbName}");
            }

            // 4. Reset to the main database
            DatabaseSwitcher::reset();
            Log::info('Reset connection to main database');

            return $dbName;
        } catch (Exception $e) {
            Log::error("Failed to create tenant for admin: {$admin->id}", [
                'database' => $dbName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            DatabaseSwitcher::reset();
            throw $e;
        }
    }

    /**
     * Delete an admin along with its landlord subscription records, invoice PDFs, and tenant database.
     */
    public function deleteTenantAdmin(Admin $admin): void
    {
        $dbName = $admin->db_name;
        $invoicePdfPaths = [];

        DB::connection('landlord')->transaction(function () use ($admin, &$invoicePdfPaths) {
            $subscriptionIds = AdminSubscription::where('admin_id', $admin->id)->pluck('id');

            if ($subscriptionIds->isNotEmpty()) {
                $paymentIds = SubscriptionPayment::whereIn('admin_subscription_id', $subscriptionIds)->pluck('id');

                $invoiceQuery = SubscriptionInvoice::where(function ($query) use ($subscriptionIds, $paymentIds) {
                    $query->whereIn('admin_subscription_id', $subscriptionIds);

                    if ($paymentIds->isNotEmpty()) {
                        $query->orWhereIn('subscription_payment_id', $paymentIds);
                    }
                });

                $invoicePdfPaths = (clone $invoiceQuery)
                    ->whereNotNull('pdf_path')
                    ->pluck('pdf_path')
                    ->all();

                $invoiceQuery->delete();
                SubscriptionPayment::whereIn('admin_subscription_id', $subscriptionIds)->delete();
                AdminSubscription::whereIn('id', $subscriptionIds)->delete();
            }

            $admin->delete();
        });

        foreach ($invoicePdfPaths as $pdfPath) {
            if (Storage::disk('local')->exists($pdfPath)) {
                Storage::disk('local')->delete($pdfPath);
            }
        }

        if (!empty($dbName) && in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $safeDbName = str_replace('`', '``', $dbName);
            DB::statement("DROP DATABASE IF EXISTS `{$safeDbName}`");
        }
    }
}
