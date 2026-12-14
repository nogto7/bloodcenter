<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Support\Home;
use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    public function index()
    {
        $settings = [];
        foreach (Home::keys() as $key) {
            $settings[$key] = SiteSetting::get($key);
        }

        return view('admin.home.index', [
            'settings' => $settings,
            'hero' => Home::hero(),
            'slide' => Home::slide(),
            'tileCount' => Home::TILES,
            // Слайдер нь нүүрний нээлтийн хэсэг тул энд удирдана
            'sliderList' => Slider::orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $rules = [
            'home_hero_cta' => 'nullable|string|max:60',
        ];

        for ($i = 1; $i <= Home::TILES; $i++) {
            $rules["home_tile{$i}_title"] = 'nullable|string|max:120';
            $rules["home_tile{$i}_desc"] = 'nullable|string|max:300';
            $rules["home_tile{$i}_label"] = 'nullable|string|max:60';
            $rules["home_tile{$i}_url"] = 'nullable|string|max:300';
        }

        $data = $request->validate($rules);

        // Зөвхөн энэ маягтад байгаа түлхүүрийг хадгална. Нээлтийн гарчиг,
        // тайлбар, зураг, холбоос нь Слайдер хэсгээс ирэх тул энд хөндөгдөхгүй.
        foreach (array_keys($rules) as $key) {
            SiteSetting::set($key, $data[$key] ?? null);
        }

        return back()->with('success', 'Нүүр хуудас шинэчлэгдлээ.');
    }
}
