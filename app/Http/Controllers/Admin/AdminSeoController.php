<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageService;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Хайлтын системийн анхны утгууд.
 *
 * Эдгээр нь хуудас өөрөө тайлбар, зураг өгөөгүй үед хэрэглэгдэнэ.
 */
class AdminSeoController extends Controller
{
    /** Зураг хадгалах фолдер (public доторх) */
    private const IMAGE_DIR = 'uploads/seo';

    public function index()
    {
        $settings = [];
        foreach (Seo::keys() as $key) {
            $settings[$key] = SiteSetting::get($key);
        }

        return view('admin.seo.index', [
            'settings' => $settings,
            'description' => Seo::siteDescription(),
            'image' => Seo::siteImage(),
            'sitemapUrl' => route('sitemap'),
        ]);
    }

    public function update(Request $request, ImageService $imageService)
    {
        $data = $request->validate([
            'seo_description' => 'nullable|string|max:300',
            'seo_keywords' => 'nullable|string|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:8192',
        ]);

        SiteSetting::set('seo_description', $data['seo_description'] ?? null);
        SiteSetting::set('seo_keywords', $data['seo_keywords'] ?? null);

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path(self::IMAGE_DIR));
            SiteSetting::set(
                'seo_image',
                $imageService->resizeAndSave($request->file('image'), self::IMAGE_DIR, 1200)
            );
        }

        return back()->with('success', 'Хайлтын системийн тохиргоо шинэчлэгдлээ.');
    }
}
