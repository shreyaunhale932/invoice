<?php

namespace App\Http\Controllers;

use App\Models\CmsPurchaseManagementPage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

class CmsPurchaseManagementPageController extends Controller
{
    public function edit()
    {
        $page = $this->page();
        $defaults = CmsPurchaseManagementPage::defaultContent();
        $content = array_replace_recursive(
            $defaults,
            Arr::only($page->content ?? [], array_keys($defaults))
        );

        return view('SuperAdmin.cms.invoice-solution.edit', [
            'content' => $content,
            'formAction' => route('superadmin.cms.purchase-management.update'),
            'pageTitle' => 'Edit Purchase Management Page',
        ]);
    }

    public function update(Request $request)
    {
        $page = $this->page();
        $rules = [
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:width=1320,height=626'],
            'dashboard_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:width=1320,height=626'],
        ];

        foreach (Arr::dot(CmsPurchaseManagementPage::defaultContent()) as $field => $value) {
            if (in_array($field, ['hero.image', 'dashboard.image'], true)) {
                continue;
            }

            $rules['content.' . $field] = ['required', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);
        $defaults = CmsPurchaseManagementPage::defaultContent();
        $content = array_replace_recursive(
            $defaults,
            Arr::only($page->content ?? [], array_keys($defaults))
        );
        $content = array_replace_recursive($content, $validated['content']);

        foreach (['hero_image' => 'hero', 'dashboard_image' => 'dashboard'] as $field => $section) {
            if ($request->hasFile($field)) {
                $content[$section]['image'] = $this->storeImage($request->file($field), $section);
            }
        }

        $page->content = $content;
        $page->save();

        return redirect()->route('superadmin.cms.purchase-management.edit')
            ->with('success', 'Purchase Management page updated successfully.');
    }

    private function page(): CmsPurchaseManagementPage
    {
        return CmsPurchaseManagementPage::firstOrCreate(
            [],
            ['content' => CmsPurchaseManagementPage::defaultContent()]
        );
    }

    private function storeImage(UploadedFile $file, string $section): string
    {
        $directory = public_path('front_assets/img/cms/purchase-management');
        File::ensureDirectoryExists($directory);

        $filename = $section . '-' . Str::uuid() . '.jpg';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        $manager = new ImageManager(new GdDriver());
        $manager->read($file->getPathname())
            ->resize(1320, 626)
            ->toJpeg(90)
            ->save($path);

        return 'front_assets/img/cms/purchase-management/' . $filename;
    }
}
