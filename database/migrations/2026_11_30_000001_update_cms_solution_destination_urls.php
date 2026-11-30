<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $solutionUrls = [
        'Invoice & Sell Management' => '/invoice-and-solution',
        'Purchase Management' => '/purchase-management',
        'Karigar & Job Work' => '/karigar-and-job-work',
        'Barcode & RFID Tagging' => '/barcode-and-rfid-tagging',
        'Discount & Scheme Management' => '/discount-and-scheme-management',
        'Real-Time MIS Reports' => '/real-time-mis-report',
        'Multi-Branch Management' => '/multi-branch-management',
        'Old Gold Exchange' => '/old-gold-exchange',
        'Inventory Management' => '/inventory-management',
    ];

    public function up(): void
    {
        foreach ($this->solutionUrls as $title => $url) {
            DB::table('cms_solutions')
                ->where('title', $title)
                ->where('url', '/invoice-and-solution')
                ->update(['url' => $url, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach ($this->solutionUrls as $title => $url) {
            if ($url === '/invoice-and-solution') {
                continue;
            }

            DB::table('cms_solutions')
                ->where('title', $title)
                ->where('url', $url)
                ->update(['url' => '/invoice-and-solution', 'updated_at' => now()]);
        }
    }
};
