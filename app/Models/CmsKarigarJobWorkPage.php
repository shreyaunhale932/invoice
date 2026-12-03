<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsKarigarJobWorkPage extends Model
{
    protected $fillable = ['content'];

    protected $casts = [
        'content' => 'array',
    ];

    public static function defaultContent(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'TRANSPARENT JOB WORK',
                'title' => 'Keep every gram and every job accountable from issue to receipt.',
                'description' => 'Create clear karigar workflows for metal issue, production stages, labour charges, wastage and final receipt reconciliation.',
                'benefits' => [
                    'Jewellery-specific workflows',
                    'Live connected data',
                ],
                'floating_label' => 'Karigar & Job Work',
                'image' => 'front_assets/img/solutions/karigar.jpg',
                'image_alt' => 'JewelERP karigar and job work dashboard',
            ],
            'challenges' => [
                'eyebrow' => 'BUSINESS CHALLENGES',
                'title' => 'Replace uncertainty with control in karigar & job work.',
                'description' => 'JewelERP brings the critical information and actions for this workflow into one connected system.',
                'items' => [
                    [
                        'title' => 'Metal outside your premises',
                        'description' => 'Issued gold is difficult to monitor across multiple karigars and jobs.',
                    ],
                    [
                        'title' => 'Uncertain production status',
                        'description' => 'Teams spend time calling for updates on pending designs and deliveries.',
                    ],
                    [
                        'title' => 'Manual weight settlement',
                        'description' => 'Issue, receipt, wastage and balance calculations are prone to mistakes.',
                    ],
                ],
            ],
            'features' => [
                'eyebrow' => 'KEY FEATURES',
                'title' => 'Everything your team needs for karigar & job work.',
                'items' => [
                    [
                        'title' => 'Metal issue register',
                        'description' => 'Track purity, fine weight and purpose for every issue.',
                    ],
                    [
                        'title' => 'Job status tracking',
                        'description' => 'See pending, in-progress and completed work at a glance.',
                    ],
                    [
                        'title' => 'Weight reconciliation',
                        'description' => 'Balance finished goods, scrap, loss and metal due.',
                    ],
                    [
                        'title' => 'Labour costing',
                        'description' => 'Calculate job charges by piece, weight or agreed method.',
                    ],
                ],
            ],
            'workflow' => [
                'eyebrow' => 'HOW IT WORKS',
                'title' => 'A clear workflow from start to finish.',
                'description' => 'Keep your team aligned with a structured process that updates connected records along the way.',
                'items' => [
                    [
                        'title' => 'Create job',
                        'description' => 'Add design, quantity, due date and karigar details.',
                    ],
                    [
                        'title' => 'Issue metal',
                        'description' => 'Record gross, purity and fine-weight movement.',
                    ],
                    [
                        'title' => 'Track production',
                        'description' => 'Update stages and monitor due work.',
                    ],
                    [
                        'title' => 'Receive & settle',
                        'description' => 'Reconcile goods, scrap, loss and labour.',
                    ],
                ],
            ],
            'benefits' => [
                'eyebrow' => 'BUSINESS BENEFITS',
                'title' => 'Less manual effort. More confident decisions.',
                'description' => 'Improve the accuracy and pace of everyday work while keeping management in control.',
                'items' => [
                    'Complete metal accountability',
                    'Accurate labour costs',
                    'Fewer overdue jobs',
                    'Faster karigar settlement',
                ],
                'card_title' => 'Built around jewellery operations',
                'card_description' => 'JewelERP connects job details with the weight, purity, value, item and karigar context your business depends on.',
            ],
            'dashboard' => [
                'eyebrow' => 'PRODUCT INTERFACE',
                'title' => 'The right information, ready when your team needs it.',
                'description' => 'A focused karigar workboard workspace keeps transactions, exceptions and results easy to understand.',
                'image' => 'front_assets/img/solutions/karigar.jpg',
                'image_alt' => 'JewelERP karigar and job work dashboard',
            ],
        ];
    }
}
