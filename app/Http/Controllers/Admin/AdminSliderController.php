<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSliderController extends Controller
{
    /**
     * Слайдер нь нүүрний нээлтийн хэсэг тул "Нүүр хуудас" дэлгэцэнд
     * нэгтгэсэн. Хуучин холбоос, хавчуургыг тэнд аваачна.
     */
    public function index()
    {
        return redirect()->route('admin.home.index');
    }

    public function create()
    {
        return view('admin.slider.create');   
    }

    // Store
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'url' => 'nullable',
            'sort' => 'nullable|integer',
            'desc' => 'nullable',
            'highlight_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'nullable|boolean',
            'bg_color' => ['nullable', 'regex:/^#[0-9a-f]{6}$/i'],
        ], ['bg_color.regex' => 'Өнгийг зураг дээр дарж дахин сонгоно уу.']);

        if ($request->hasFile('highlight_image')) {
            // Жижигрүүлж хадгална. Өмнө нь эх файлыг хэвээр нь, клиентийн
            // өгсөн нэрээр хуулдаг байсан тул нүүрэнд 1.6 MB зураг гарч,
            // файлын нэрийг гаднаас тодорхойлох боломжтой байв.
            $data['highlight_image'] = app(ImageService::class)
                ->resizeAndSave($request->file('highlight_image'), 'uploads/slider', 1600, 78);
        }

        // $data['publish_at'] = $data['publish_at'] ?? now();

        // Шууд идэвхтэй болгоно
        $data['active'] = 1;

        $slider = Slider::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Мэдээлэл амжилттай нэмэгдлээ',
            'data' => $slider
        ]);

        // return redirect()->route('admin.slider.create')->with('success', 'Мэдээ амжилттай хадгалагдлаа');
    }

    // Update
    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'url' => 'nullable',
            'sort' => 'nullable|integer',
            'desc' => 'nullable',
            'highlight_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'nullable|boolean',
            'bg_color' => ['nullable', 'regex:/^#[0-9a-f]{6}$/i'],
        ], ['bg_color.regex' => 'Өнгийг зураг дээр дарж дахин сонгоно уу.']);

        if ($request->hasFile('highlight_image')) {

            // 🔥 Хуучин зургийг устгах
            if ($slider->highlight_image && File::exists(public_path($slider->highlight_image))) {
                File::delete(public_path($slider->highlight_image));
            }

            $data['highlight_image'] = app(ImageService::class)
                ->resizeAndSave($request->file('highlight_image'), 'uploads/slider', 1600, 78);
        }

        $slider->update($data);

        return redirect()->route('admin.home.index')->with('success', 'Слайд шинэчлэгдлээ');
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {

            $file = $request->file('upload');
            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/slider'), $filename);

            return response()->json([
                "uploaded" => true,
                "url" => asset('uploads/slider/'.$filename)
            ]);
        }

        return response()->json([
            "uploaded" => false,
            "error" => [
                "message" => "File not uploaded"
            ]
        ]);
    }

    public function edit(Slider $slider)
    {
        return view('admin.slider.edit', compact('slider'));
    }

    public function destroy(Slider $slider)
    {
        // 🔥 Зургийг устгах
        if ($slider->highlight_image && File::exists(public_path($slider->highlight_image))) {
            File::delete(public_path($slider->highlight_image));
        }

        $slider->delete();

        return redirect()->route('admin.home.index')->with('success', 'Слайд устгагдлаа');
    }
}
