<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsPurchaseManagementPage extends Model
{
    protected $fillable = ['content'];

    protected $casts = [
        'content' => 'array',
    ];

    public static function defaultContent(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'CONTROLLED PROCUREMENT',
                'title' => 'Know exactly what you purchased, received and still owe.',
                'description' => 'Manage jewellery purchases from vendor order to inward entry with transparent weight, purity, cost, tax and payable tracking.',
                'benefits' => [
                    'Jewellery-specific workflows',
                    'Live connected data',
                ],
                'floating_label' => 'Purchase Management',
                'image' => 'front_assets/img/solutions/purchase-management.jpg',
                'image_alt' => 'Jewellery purchase management dashboard',
            ],
            'challenges' => [
                'eyebrow' => 'BUSINESS CHALLENGES',
                'title' => 'Replace uncertainty with control in purchase and sell management.',
                'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                'items' => [
                    [
                        'title' => 'Unclear landed cost',
                        'description' => 'Metal, stones, charges and taxes are often tracked in separate sheets.',
                    ],
                    [
                        'title' => 'Receipt mismatches',
                        'description' => 'Ordered quantity and actual weight received can differ without a clear audit trail.',
                    ],
                    [
                        'title' => 'Vendor reconciliation delays',
                        'description' => 'Pending approvals, returns and balances make settlement time-consuming.',
                    ],
                ],
            ],
            'features' => [
                'eyebrow' => 'KEY FEATURES',
                'title' => 'Everything your team needs for purchase management.',
                'items' => [
                    [
                        'title' => 'Purchase inward',
                        'description' => 'Record item, weight, purity, stone and charge details together.',
                    ],
                    [
                        'title' => 'Vendor ledgers',
                        'description' => 'Track invoices, returns, payments and outstanding balances.',
                    ],
                    [
                        'title' => 'Cost allocation',
                        'description' => 'Build an accurate landed cost for every received item.',
                    ],
                    [
                        'title' => 'Approval controls',
                        'description' => 'Keep purchases reviewable before they affect stock and accounts.',
                    ],
                ],
            ],
            'workflow' => [
                'eyebrow' => 'HOW IT WORKS',
                'title' => 'A clear workflow from start to finish.',
                'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                'items' => [
                    [
                        'title' => 'Record purchase',
                        'description' => 'Enter vendor document and commercial terms.',
                    ],
                    [
                        'title' => 'Receive stock',
                        'description' => 'Capture actual pieces, weight, purity and stones.',
                    ],
                    [
                        'title' => 'Verify',
                        'description' => 'Compare purchase details and route exceptions for approval.',
                    ],
                    [
                        'title' => 'Post',
                        'description' => 'Update inventory, costing and vendor payable together.',
                    ],
                ],
            ],
            'benefits' => [
                'eyebrow' => 'BUSINESS BENEFITS',
                'title' => 'Less manual effort. More confident decisions.',
                'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                'items' => [
                    'Reliable landed costs',
                    'Traceable inward stock',
                    'Faster vendor reconciliation',
                    'Stronger purchase controls',
                ],
                'card_title' => 'Built around jewellery operations',
                'card_description' => 'JewelERP connects transaction detail with the weight, purity, value, item and vendor context your business depends on.',
            ],
            'dashboard' => [
                'eyebrow' => 'PRODUCT INTERFACE',
                'title' => 'The right information, ready when your team needs it.',
                'description' => 'A focused purchase inward workspace keeps transactions, exceptions and results easy to understand.',
                'image' => 'front_assets/img/solutions/purchase-management.jpg',
                'image_alt' => 'JewelERP purchase management dashboard',
            ],
        ];
    }
}
