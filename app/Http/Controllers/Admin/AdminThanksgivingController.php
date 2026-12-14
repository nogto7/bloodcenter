<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\ThanksgivingItem;
use App\Services\ImageService;
use App\Support\Thanksgiving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Support\Ordering;

class AdminThanksgivingController extends Controller
{
    /** Зураг хадгалах фолдер (public доторх) */
    private const IMAGE_DIR = 'uploads/thanksgiving';

    /** Админы үндсэн хуудас: хуудасны тохиргоо + дэд жагсаалтууд */
    public function index()
    {
        $settings = Thanksgiving::raw();
        $items = Thanksgiving::items(false);
        $types = ThanksgivingItem::types();
        $modes = Thanksgiving::modes();

        return view('admin.thanksgiving.index', compact('settings', 'items', 'types', 'modes'));
    }

    /** Хуудасны ерөнхий мэдээллийг хадгална */
    public function update(Request $request, ImageService $imageService)
    {
        $data = $request->validate([
            'thanksgiving_active' => 'nullable|boolean',
            'thanksgiving_mode' => 'nullable|in:'.implode(',', array_keys(Thanksgiving::modes())),
            'thanksgiving_badge' => 'nullable|string|max:100',
            'thanksgiving_title' => 'nullable|string|max:200',
            'thanksgiving_short_desc' => 'nullable|string|max:500',
            'thanksgiving_event_date' => 'nullable|date',
            'thanksgiving_event_time' => 'nullable|string|max:100',
            'thanksgiving_location' => 'nullable|string|max:300',
            // site_settings.value нь TEXT (~64KB) тул хязгаар тавина
            'thanksgiving_content' => 'nullable|string|max:60000',
            'thanksgiving_contact' => 'nullable|string|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'remove_image' => 'nullable|boolean',
        ]);

        $image = SiteSetting::get('thanksgiving_image');

        if ($request->boolean('remove_image')) {
            $this->deleteImage($image);
            $image = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($image);
            $image = $this->storeImage($request->file('image'), $imageService);
        }

        SiteSetting::set('thanksgiving_image', $image);
        SiteSetting::set('thanksgiving_active', $request->boolean('thanksgiving_active') ? '1' : '0');

        foreach (Thanksgiving::KEYS as $key) {
            if (in_array($key, ['thanksgiving_image', 'thanksgiving_active'], true)) {
                continue;
            }

            SiteSetting::set($key, $data[$key] ?? null);
        }

        Thanksgiving::forget();

        return back()->with('success', 'Талархлын өдрийн мэдээлэл хадгалагдлаа');
    }

    /** Шинэ дэд мэдээлэл (хөтөлбөр / талархал хүртэгч / зураг) нэмэх */
    public function storeItem(Request $request, ImageService $imageService)
    {
        $data = $this->validateItem($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), $imageService);
        }

        ThanksgivingItem::create($data);

        return back()->with('success', 'Мэдээлэл нэмэгдлээ');
    }

    public function editItem(ThanksgivingItem $item)
    {
        $types = ThanksgivingItem::types();

        return view('admin.thanksgiving.edit_item', compact('item', 'types'));
    }

    public function updateItem(Request $request, ThanksgivingItem $item, ImageService $imageService)
    {
        $data = $this->validateItem($request);

        if ($request->boolean('remove_image')) {
            $this->deleteImage($item->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $this->storeImage($request->file('image'), $imageService);
        }

        $item->update($data);

        return redirect()
            ->route('admin.thanksgiving.index')
            ->with('success', 'Мэдээлэл шинэчлэгдлээ');
    }

    public function destroyItem(ThanksgivingItem $item)
    {
        $this->deleteImage($item->image);
        $item->delete();

        return back()->with('success', 'Мэдээлэл устгагдлаа');
    }

    /** TinyMCE editor-ийн зураг хуулах endpoint */
    public function upload(Request $request, ImageService $imageService)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'No file'], 400);
        }

        $request->validate([
            'file' => 'image|mimes:jpeg,png,jpg,gif,webp|max:8192',
        ]);

        $path = $this->storeImage($request->file('file'), $imageService);

        return response()->json(['location' => asset($path)]);
    }

    private function validateItem(Request $request): array
    {
        $data = $request->validate([
            'type' => 'required|in:'.implode(',', array_keys(ThanksgivingItem::types())),
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:200',
            'organization' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:5000',
            // Видео бол YouTube линк заавал шаардлагатай
            'link' => 'nullable|string|max:500|required_if:type,video',
            'sort' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'remove_image' => 'nullable|boolean',
        ]);

        // Файл болон туслах талбарууд DB-д хадгалагдахгүй
        unset($data['image'], $data['remove_image']);

        // Хоосон бол төрлийнхөө жагсаалтын төгсгөлд
        $data['sort'] = $data['sort'] ?? Ordering::next(ThanksgivingItem::class, 'sort', ['type' => $data['type'] ?? null]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function storeImage($file, ImageService $imageService): string
    {
        File::ensureDirectoryExists(public_path(self::IMAGE_DIR));

        return $imageService->resizeAndSave($file, self::IMAGE_DIR, 1400);
    }

    private function deleteImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        // Зөвхөн өөрийн фолдор доторх файлыг устгана
        if (!str_starts_with($path, self::IMAGE_DIR.'/')) {
            return;
        }

        if (File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
