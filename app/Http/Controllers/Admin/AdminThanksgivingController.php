<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThanksgivingEvent;
use App\Models\ThanksgivingItem;
use App\Services\ImageService;
use App\Support\Ordering;
use App\Support\Thanksgiving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AdminThanksgivingController extends Controller
{
    /** Зураг хадгалах фолдер (public доторх) */
    private const IMAGE_DIR = 'uploads/thanksgiving';

    /** Арга хэмжээнүүдийн жагсаалт: удахгүй болох нь дээр, өнгөрсөн нь доор */
    public function index()
    {
        $events = ThanksgivingEvent::withCount('items')->newest()->get();

        $groups = [
            ThanksgivingEvent::MODE_UPCOMING => $events->where('mode', ThanksgivingEvent::MODE_UPCOMING)->values(),
            ThanksgivingEvent::MODE_PAST => $events->where('mode', ThanksgivingEvent::MODE_PAST)->values(),
        ];

        $modes = ThanksgivingEvent::modes();
        $nextYear = (int) (ThanksgivingEvent::max('year') ?: date('Y') - 1) + 1;

        return view('admin.thanksgiving.index', compact('events', 'groups', 'modes', 'nextYear'));
    }

    /** Нэг арга хэмжээний дэлгэрэнгүй: мэдээлэл + дэд жагсаалтууд */
    public function edit(ThanksgivingEvent $event)
    {
        $items = Thanksgiving::items($event, false);
        $types = ThanksgivingItem::types();
        $modes = ThanksgivingEvent::modes();

        return view('admin.thanksgiving.edit', compact('event', 'items', 'types', 'modes'));
    }

    /** Шинэ арга хэмжээ үүсгэнэ */
    public function store(Request $request)
    {
        $data = $this->validateEvent($request);

        $event = ThanksgivingEvent::create($data);

        $this->applyFeatured($request, $event);
        Thanksgiving::forget();

        return redirect()
            ->route('admin.thanksgiving.edit', $event)
            ->with('success', 'Арга хэмжээ үүслээ. Одоо мэдээллийг нь бөглөнө үү');
    }

    /** Арга хэмжээний мэдээллийг хадгална */
    public function update(Request $request, ThanksgivingEvent $event, ImageService $imageService)
    {
        $data = $this->validateEvent($request, $event);

        $image = $event->image;

        if ($request->boolean('remove_image')) {
            $this->deleteImage($image);
            $image = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($image);
            $image = $this->storeImage($request->file('image'), $imageService);
        }

        $data['image'] = $image;
        $event->update($data);

        $this->applyFeatured($request, $event);
        Thanksgiving::forget();

        return back()->with('success', 'Арга хэмжээний мэдээлэл хадгалагдлаа');
    }

    public function destroy(ThanksgivingEvent $event)
    {
        $this->deleteImage($event->image);

        foreach ($event->items as $item) {
            $this->deleteImage($item->image);
        }

        $event->items()->delete();
        $event->delete();

        Thanksgiving::forget();

        return redirect()
            ->route('admin.thanksgiving.index')
            ->with('success', 'Арга хэмжээ устгагдлаа');
    }

    /** Шинэ дэд мэдээлэл (хөтөлбөр / талархал хүртэгч / видео / зураг) нэмэх */
    public function storeItem(Request $request, ThanksgivingEvent $event, ImageService $imageService)
    {
        $data = $this->validateItem($request, $event);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), $imageService);
        }

        $event->items()->create($data);

        Thanksgiving::forget();

        return back()->with('success', 'Мэдээлэл нэмэгдлээ');
    }

    public function editItem(ThanksgivingItem $item)
    {
        $types = ThanksgivingItem::types();
        $event = $item->event;

        return view('admin.thanksgiving.edit_item', compact('item', 'types', 'event'));
    }

    public function updateItem(Request $request, ThanksgivingItem $item, ImageService $imageService)
    {
        $data = $this->validateItem($request, $item->event);

        if ($request->boolean('remove_image')) {
            $this->deleteImage($item->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $this->storeImage($request->file('image'), $imageService);
        }

        $item->update($data);

        Thanksgiving::forget();

        return redirect()
            ->route('admin.thanksgiving.edit', $item->event_id)
            ->with('success', 'Мэдээлэл шинэчлэгдлээ');
    }

    public function destroyItem(ThanksgivingItem $item)
    {
        $this->deleteImage($item->image);
        $item->delete();

        Thanksgiving::forget();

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

    /**
     * Нүүр хуудсанд гарах арга хэмжээ ганц байна.
     * Энийг онцолбол бусдынх нь тэмдэглэгээг авна.
     */
    private function applyFeatured(Request $request, ThanksgivingEvent $event): void
    {
        if (! $request->boolean('is_featured')) {
            $event->update(['is_featured' => false]);

            return;
        }

        ThanksgivingEvent::where('id', '!=', $event->id)->update(['is_featured' => false]);
        $event->update(['is_featured' => true]);
    }

    private function validateEvent(Request $request, ?ThanksgivingEvent $event = null): array
    {
        $data = $request->validate([
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
                Rule::unique('thanksgiving_events', 'year')->ignore($event?->id),
            ],
            'title' => 'nullable|string|max:200',
            'badge' => 'nullable|string|max:100',
            'short_desc' => 'nullable|string|max:500',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:300',
            // content нь TEXT (~64KB) тул хязгаар тавина
            'content' => 'nullable|string|max:60000',
            'contact' => 'nullable|string|max:300',
            'mode' => 'nullable|in:'.implode(',', array_keys(ThanksgivingEvent::modes())),
            'is_published' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'remove_image' => 'nullable|boolean',
        ], [
            'year.unique' => 'Тухайн онд арга хэмжээ аль хэдийн бүртгэгдсэн байна',
        ]);

        // Файл болон туслах талбарууд энд хадгалагдахгүй
        unset($data['image'], $data['remove_image']);

        $data['mode'] = $data['mode'] ?? ThanksgivingEvent::MODE_UPCOMING;
        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = (string) $data['year'];

        return $data;
    }

    private function validateItem(Request $request, ?ThanksgivingEvent $event): array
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

        // Хоосон бол тухайн арга хэмжээний төрлийн жагсаалтын төгсгөлд
        $data['sort'] = $data['sort'] ?? Ordering::next(ThanksgivingItem::class, 'sort', [
            'event_id' => $event?->id,
            'type' => $data['type'] ?? null,
        ]);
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
