<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = Schema::connection('landlord');

        if (!$schema->hasTable('admins') || !$schema->hasColumn('admins', 'state_code')) {
            return;
        }

        $admins = DB::connection('landlord')
            ->table('admins')
            ->select('id', 'state', 'state_code')
            ->whereNotNull('state')
            ->where('state', '!=', '')
            ->get();

        foreach ($admins as $admin) {
            if (!empty(trim((string) $admin->state_code))) {
                continue;
            }

            $code = Admin::resolveStateCode($admin->state);
            if ($code !== null) {
                DB::connection('landlord')
                    ->table('admins')
                    ->where('id', $admin->id)
                    ->update(['state_code' => $code]);
            }
        }
    }

    public function down(): void
    {
        // Data backfill only; no destructive rollback required.
    }
};
