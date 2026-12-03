<?php

namespace App\Http\Controllers;

use App\Models\CmsSolutionDetailPage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

class CmsSolutionDetailPageController extends Controller
{
    private const PAGE_EDITOR_CONFIG = [
        'barcode-and-rfid-tagging' => [
            'route_prefix' => 'barcode-tagging',
            'title' => 'Edit Barcode & RFID Tagging Page',
        ],
        'discount-and-scheme-management' => [
            'route_prefix' => 'discount-scheme',
            'title' => 'Edit Discount & Scheme Management Page',
        ],
        'real-time-mis-report' => [
            'route_prefix' => 'real-time-mis',
            'title' => 'Edit Real-Time MIS Reports Page',
        ],
        'multi-branch-management' => [
            'route_prefix' => 'multi-branch',
            'title' => 'Edit Multi-Branch Management Page',
        ],
        'old-gold-exchange' => [
            'route_prefix' => 'old-gold',
            'title' => 'Edit Old Gold Exchange Page',
        ],
        'inventory-management' => [
            'route_prefix' => 'inventory-management',
            'title' => 'Edit Inventory Management Page',
        ],
    ];

    public function editBarcode()
    {
        return $this->editPage('barcode-and-rfid-tagging');
    }

    public function updateBarcode(Request $request)
    {
        return $this->updatePage($request, 'barcode-and-rfid-tagging');
    }

    public function editDiscount()
    {
        return $this->editPage('discount-and-scheme-management');
    }

    public function updateDiscount(Request $request)
    {
        return $this->updatePage($request, 'discount-and-scheme-management');
    }

    public function editRealTimeMis()
    {
        return $this->editPage('real-time-mis-report');
    }

    public function updateRealTimeMis(Request $request)
    {
        return $this->updatePage($request, 'real-time-mis-report');
    }

    public function editMultiBranch()
    {
        return $this->editPage('multi-branch-management');
    }

    public function updateMultiBranch(Request $request)
    {
        return $this->updatePage($request, 'multi-branch-management');
    }

    public function editOldGold()
    {
        return $this->editPage('old-gold-exchange');
    }

    public function updateOldGold(Request $request)
    {
        return $this->updatePage($request, 'old-gold-exchange');
    }

    public function editInventory()
    {
        return $this->editPage('inventory-management');
    }

    public function updateInventory(Request $request)
    {
        return $this->updatePage($request, 'inventory-management');
    }

    private function editPage(string $pageKey)
    {
        $page = $this->page($pageKey);
        $defaults = CmsSolutionDetailPage::defaultContent($pageKey);
        $content = array_replace_recursive(
            $defaults,
            Arr::only($page->content ?? [], array_keys($defaults))
        );
        $config = self::PAGE_EDITOR_CONFIG[$pageKey];

        return view('SuperAdmin.cms.invoice-solution.edit', [
            'content' => $content,
            'formAction' => route('superadmin.cms.' . $config['route_prefix'] . '.update'),
            'pageTitle' => $config['title'],
        ]);
    }

    private function updatePage(Request $request, string $pageKey)
    {
        $page = $this->page($pageKey);
        $defaults = CmsSolutionDetailPage::defaultContent($pageKey);
        $rules = [
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:width=1320,height=626'],
            'dashboard_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:width=1320,height=626'],
        ];

        foreach (Arr::dot($defaults) as $field => $value) {
            if (in_array($field, ['hero.image', 'dashboard.image'], true)) {
                continue;
            }

            $rules['content.' . $field] = ['required', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);
        $content = array_replace_recursive(
            $defaults,
            Arr::only($page->content ?? [], array_keys($defaults))
        );
        $content = array_replace_recursive($content, $validated['content']);

        foreach (['hero_image' => 'hero', 'dashboard_image' => 'dashboard'] as $field => $section) {
            if ($request->hasFile($field)) {
                $content[$section]['image'] = $this->storeImage(
                    $request->file($field),
                    $pageKey,
                    $section
                );
            }
        }

        $page->content = $content;
        $page->save();

        $routePrefix = self::PAGE_EDITOR_CONFIG[$pageKey]['route_prefix'];

        return redirect()->route('superadmin.cms.' . $routePrefix . '.edit')
            ->with('success', 'Solution detail page updated successfully.');
    }

    private function page(string $pageKey): CmsSolutionDetailPage
    {
        return CmsSolutionDetailPage::firstOrCreate(
            ['page_key' => $pageKey],
            ['content' => CmsSolutionDetailPage::defaultContent($pageKey)]
        );
    }

    private function storeImage(UploadedFile $file, string $pageKey, string $section): string
    {
        $directory = public_path('front_assets/img/cms/' . $pageKey);
        File::ensureDirectoryExists($directory);

        $filename = $section . '-' . Str::uuid() . '.jpg';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        $manager = new ImageManager(new GdDriver());
        $manager->read($file->getPathname())
            ->resize(1320, 626)
            ->toJpeg(90)
            ->save($path);

        return 'front_assets/img/cms/' . $pageKey . '/' . $filename;
    }
}
