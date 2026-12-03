<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class CmsSolutionDetailPage extends Model
{
    protected $fillable = ['page_key', 'content'];

    protected $casts = [
        'content' => 'array',
    ];

    public static function defaultContent(string $pageKey): array
    {
        $pages = [
            'barcode-and-rfid-tagging' => [
                'hero' => [
                    'eyebrow' => 'Instant item identification',
                    'title' => 'Give every jewellery piece a fast, accurate digital identity.',
                    'description' => 'Generate jewellery labels and connect each item to its weight, purity, design, stone, price and location using barcode or RFID.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Barcode & RFID Tagging',
                    'image' => 'front_assets/img/solutions/barcode.jpg',
                    'image_alt' => 'Jewellery barcode and RFID tagging dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in barcode & RFID tagging.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Slow item lookup', 'description' => 'Counter teams lose time searching for product and pricing details.'],
                        ['title' => 'Manual stock counting', 'description' => 'Physical verification takes days and interrupts regular operations.'],
                        ['title' => 'Mislabelled inventory', 'description' => 'Disconnected tags create pricing errors and unreliable stock data.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for barcode & RFID tagging.',
                    'items' => [
                        ['title' => 'Flexible tag design', 'description' => 'Configure tag content for your products and printers.'],
                        ['title' => 'Barcode & RFID support', 'description' => 'Choose the identification method that fits each workflow.'],
                        ['title' => 'Rapid stock count', 'description' => 'Verify items efficiently and surface mismatches sooner.'],
                        ['title' => 'Full item record', 'description' => 'Open design, weight, cost, price and movement history instantly.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Create item', 'description' => 'Capture complete jewellery attributes.'],
                        ['title' => 'Generate ID', 'description' => 'Assign a unique barcode or RFID identity.'],
                        ['title' => 'Print & attach', 'description' => 'Produce the appropriate jewellery tag.'],
                        ['title' => 'Scan anywhere', 'description' => 'Use the tag for billing, transfer and audit.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => ['Faster item lookup', 'Fewer tagging errors', 'Quicker stock verification', 'Traceable item movement'],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused tagging console workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/barcode.jpg',
                    'image_alt' => 'JewelERP barcode and RFID tagging dashboard',
                ],
            ],
            'discount-and-scheme-management' => [
                'hero' => [
                    'eyebrow' => 'Offers with control',
                    'title' => 'Run compelling offers without losing pricing discipline.',
                    'description' => 'Set clear discount permissions, promotional rules and customer jewellery schemes while keeping margins and approvals visible.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Discount & Scheme Management',
                    'image' => 'front_assets/img/solutions/discount.jpg',
                    'image_alt' => 'Jewellery discount and scheme management dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in discount & scheme management.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Inconsistent discounting', 'description' => 'Counter-level decisions can create uneven pricing and margin leakage.'],
                        ['title' => 'Manual scheme tracking', 'description' => 'Installments, maturity and redemption are difficult to manage in spreadsheets.'],
                        ['title' => 'Limited promotion insight', 'description' => 'Teams cannot easily see which offers drive profitable sales.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for discount & scheme management.',
                    'items' => [
                        ['title' => 'Rule-based offers', 'description' => 'Configure offers by product, period, customer or value.'],
                        ['title' => 'Approval limits', 'description' => 'Define discount authority by role and transaction.'],
                        ['title' => 'Jewellery schemes', 'description' => 'Manage enrollment, installments, maturity and redemption.'],
                        ['title' => 'Offer performance', 'description' => 'Review usage, sales contribution and discount value.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Define rules', 'description' => 'Choose eligibility, duration and benefit.'],
                        ['title' => 'Publish', 'description' => 'Make the offer available at selected branches.'],
                        ['title' => 'Apply', 'description' => 'JewelERP validates the rule during billing.'],
                        ['title' => 'Measure', 'description' => 'Track redemptions and business impact.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => ['Protected margins', 'Simpler scheme servicing', 'Consistent promotions', 'Clear offer performance'],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused campaign manager workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/discount.jpg',
                    'image_alt' => 'JewelERP discount and scheme management dashboard',
                ],
            ],
            'real-time-mis-report' => [
                'hero' => [
                    'eyebrow' => 'Decisions backed by live data',
                    'title' => 'See what is happening across your jewellery business right now.',
                    'description' => 'Bring sales, stock, margin, purchases, branches and teams into clear operational dashboards built for faster decisions.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Real-Time MIS Reports',
                    'image' => 'front_assets/img/solutions/real-mis.jpg',
                    'image_alt' => 'Real-time jewellery business reporting dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in real-time MIS reports.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Delayed reporting', 'description' => 'By the time spreadsheets are consolidated, the opportunity has passed.'],
                        ['title' => 'Conflicting numbers', 'description' => 'Different reports and manual formulas create debates instead of decisions.'],
                        ['title' => 'Hidden exceptions', 'description' => 'Slow stock, weak margins and unusual movements are easy to miss.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for real-time MIS reports.',
                    'items' => [
                        ['title' => 'Live dashboards', 'description' => 'Monitor the business using current operational data.'],
                        ['title' => 'Drill-down analysis', 'description' => 'Move from KPI to branch, category and transaction detail.'],
                        ['title' => 'Role-based views', 'description' => 'Give each team the metrics relevant to its decisions.'],
                        ['title' => 'Exportable reports', 'description' => 'Share structured insights for review and follow-up.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Capture', 'description' => 'Transactions update connected operational data.'],
                        ['title' => 'Consolidate', 'description' => 'JewelERP organizes results across modules.'],
                        ['title' => 'Analyze', 'description' => 'Filter and drill into the KPI that matters.'],
                        ['title' => 'Act', 'description' => 'Use a shared view to make the next decision.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => [
                        'Faster management decisions',
                        'Early exception detection',
                        'One trusted view of performance',
                        'Less spreadsheet work',
                    ],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused executive MIS workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/real-mis.jpg',
                    'image_alt' => 'JewelERP business management dashboard',
                ],
            ],
            'multi-branch-management' => [
                'hero' => [
                    'eyebrow' => 'Connected jewellery retail',
                    'title' => 'Run every branch with shared visibility and local control.',
                    'description' => 'Connect stores, warehouses and head office so stock, pricing, customers and performance stay coordinated across locations.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Multi-Branch Management',
                    'image' => 'front_assets/img/solutions/multi-brach.png',
                    'image_alt' => 'Multi-branch jewellery business dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in multi-branch management.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Siloed store data', 'description' => 'Each location works with a different picture of stock and performance.'],
                        ['title' => 'Slow stock transfers', 'description' => 'Teams cannot confidently promise an item held at another branch.'],
                        ['title' => 'Inconsistent controls', 'description' => 'Pricing and operational processes vary without central governance.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for multi-branch management.',
                    'items' => [
                        ['title' => 'Central dashboard', 'description' => 'View all locations with controlled branch-level access.'],
                        ['title' => 'Inter-branch transfer', 'description' => 'Request, dispatch and receive stock with traceability.'],
                        ['title' => 'Shared customer view', 'description' => 'Recognize customer history across authorized stores.'],
                        ['title' => 'Central price control', 'description' => 'Coordinate rates, offers and policies from one place.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Connect locations', 'description' => 'Configure branches, warehouses and users.'],
                        ['title' => 'Set controls', 'description' => 'Define access, prices and shared processes.'],
                        ['title' => 'Operate locally', 'description' => 'Branches bill, receive and transfer normally.'],
                        ['title' => 'Manage centrally', 'description' => 'Review consolidated stock and performance.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => [
                        'Network-wide stock visibility',
                        'Consistent retail controls',
                        'Faster branch coordination',
                        'Consolidated reporting',
                    ],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused branch command centre workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/multi-brach.png',
                    'image_alt' => 'JewelERP multi-branch management dashboard',
                ],
            ],
            'inventory-management' => [
                'hero' => [
                    'eyebrow' => 'Complete stock visibility',
                    'title' => 'Know what you own, where it is and how it is performing.',
                    'description' => 'Track every jewellery item from inward to sale with the attributes, location, movement and ageing insight your teams need.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Inventory Management',
                    'image' => 'front_assets/img/solutions/inventory managemnet.jpg',
                    'image_alt' => 'Jewellery inventory management dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in inventory management.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Unclear stock position', 'description' => 'Teams cannot quickly confirm item-level availability across locations.'],
                        ['title' => 'Slow-moving capital', 'description' => 'Ageing designs remain unnoticed while working capital stays locked.'],
                        ['title' => 'Difficult reconciliation', 'description' => 'Pieces, gross weight and fine weight do not always align during audit.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for inventory management.',
                    'items' => [
                        ['title' => 'Item-level inventory', 'description' => 'Track piece, weight, purity, stones, category and design.'],
                        ['title' => 'Movement history', 'description' => 'Follow each item through inward, transfer, issue and sale.'],
                        ['title' => 'Ageing analysis', 'description' => 'Identify slow stock by age, category, branch or supplier.'],
                        ['title' => 'Physical verification', 'description' => 'Compare counted stock with system records efficiently.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Capture item', 'description' => 'Create the complete jewellery stock record.'],
                        ['title' => 'Identify', 'description' => 'Assign a barcode or RFID tag.'],
                        ['title' => 'Track movement', 'description' => 'Update location through every stock workflow.'],
                        ['title' => 'Review & act', 'description' => 'Use ageing and availability insight to optimize stock.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => [
                        'Higher stock accuracy',
                        'Faster item availability checks',
                        'Lower working-capital lockup',
                        'Stronger loss prevention',
                    ],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused inventory overview workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/inventory managemnet.jpg',
                    'image_alt' => 'JewelERP inventory management dashboard',
                ],
            ],
            'old-gold-exchange' => [
                'hero' => [
                    'eyebrow' => 'Confident exchange valuation',
                    'title' => 'Make old gold exchange transparent for your team and customer.',
                    'description' => 'Guide testing, deductions, net fine weight, rate application and invoice adjustment through one documented exchange process.',
                    'benefits' => ['Jewellery-specific workflows', 'Live connected data'],
                    'floating_label' => 'Old Gold Exchange',
                    'image' => 'front_assets/img/solutions/old-gold.jpg',
                    'image_alt' => 'Old gold exchange valuation dashboard',
                ],
                'challenges' => [
                    'eyebrow' => 'BUSINESS CHALLENGES',
                    'title' => 'Replace uncertainty with control in old gold exchange.',
                    'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                    'items' => [
                        ['title' => 'Inconsistent valuation', 'description' => 'Purity, deductions and rates may be applied differently across counters.'],
                        ['title' => 'Limited audit trail', 'description' => 'Manual calculations make it difficult to explain the final exchange value.'],
                        ['title' => 'Disconnected settlement', 'description' => 'Exchange value is not always tied cleanly to the new sale and accounts.'],
                    ],
                ],
                'features' => [
                    'eyebrow' => 'KEY FEATURES',
                    'title' => 'Everything your team needs for old gold exchange.',
                    'items' => [
                        ['title' => 'Purity-based valuation', 'description' => 'Calculate value from tested purity and net eligible weight.'],
                        ['title' => 'Clear deductions', 'description' => 'Record stones, impurities and applicable processing deductions.'],
                        ['title' => 'Rate control', 'description' => 'Apply the authorized exchange rate for the transaction.'],
                        ['title' => 'Invoice adjustment', 'description' => 'Use approved exchange value directly in the new sale.'],
                    ],
                ],
                'workflow' => [
                    'eyebrow' => 'HOW IT WORKS',
                    'title' => 'A clear workflow from start to finish.',
                    'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                    'items' => [
                        ['title' => 'Receive & test', 'description' => 'Record customer item and assessed purity.'],
                        ['title' => 'Weigh & deduct', 'description' => 'Calculate eligible net and fine weight.'],
                        ['title' => 'Value', 'description' => 'Apply the approved rate and charges.'],
                        ['title' => 'Settle', 'description' => 'Adjust the exchange against the customer invoice.'],
                    ],
                ],
                'benefits' => [
                    'eyebrow' => 'BUSINESS BENEFITS',
                    'title' => 'Less manual effort. More confident decisions.',
                    'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                    'items' => [
                        'Consistent valuations',
                        'Traceable approvals',
                        'Transparent customer explanation',
                        'Accurate sale settlement',
                    ],
                    'card_title' => 'Built around jewellery operations',
                    'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and customer context your business depends on.',
                ],
                'dashboard' => [
                    'eyebrow' => 'PRODUCT INTERFACE',
                    'title' => 'The right information, ready when your team needs it.',
                    'description' => 'A focused exchange valuation workspace keeps transactions, exceptions and results easy to understand.',
                    'image' => 'front_assets/img/solutions/old-gold.jpg',
                    'image_alt' => 'JewelERP old gold exchange dashboard',
                ],
            ],
        ];

        if (!isset($pages[$pageKey])) {
            throw new InvalidArgumentException('Unsupported solution detail page.');
        }

        return $pages[$pageKey];
    }
}
