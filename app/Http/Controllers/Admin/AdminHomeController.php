<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageService;
use App\Support\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminHomeController extends Controller
{
    /** Зураг хадгалах фолдер (public доторх) */
    private const IMAGE_DIR = 'uploads/home';

    public function index()
    {
        $settings = [];
        foreach (Home::keys() as $key) {
            $settings[$key] = SiteSetting::get($key);
        }

        return view('admin.home.index', [
            'settings' => $settings,
            'hero' => Home::hero(),
            'tileCount' => Home::TILES,
        ]);
    }

    public function update(Request $request, ImageService $imageService)
    {
        $rules = [
            'home_hero_title' => 'nullable|string|max:200',
            'home_hero_lede' => 'nullable|string|max:600',
            'home_hero_cta' => 'nullable|string|max:60',
            'home_hero_cta_url' => 'nullable|string|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
        ];

        for ($i = 1; $i <= Home::TILES; $i++) {
            $rules["home_tile{$i}_title"] = 'nullable|string|max:120';
            $rules["home_tile{$i}_desc"] = 'nullable|string|max:300';
            $rules["home_tile{$i}_label"] = 'nullable|string|max:60';
            $rules["home_tile{$i}_url"] = 'nullable|string|max:300';
        }

        $data = $request->validate($rules);

        foreach (Home::keys() as $key) {
            if ($key === 'home_hero_image') {
                continue;
            }

            SiteSetting::set($key, $data[$key] ?? null);
        }

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path(self::IMAGE_DIR));
            SiteSetting::set('home_hero_image', $imageService->resizeAndSave($request->file('image'), self::IMAGE_DIR, 1400));
        }

        return back()->with('success', 'Нүүр хуудас шинэчлэгдлээ.');
    }
}
