<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Folder;
use App\Models\Menu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FileManagerController extends Controller
{

    /**
     * Зөвшөөрөх өргөтгөл. Бүлгийн мөрийн "Зураг" төрөл файлын сангаас
     * зураг сонгодог тул зураг оруулах боломжгүй байж болохгүй.
     * SVG-г зориуд оруулаагүй: дотроо script агуулж болох бөгөөд
     * файлууд сайттай нэг домэйнээс үйлчилдэг.
     */
    private const ALLOWED = 'pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,gif';

    /** Серверийн жинхэнэ хязгаар (upload_max_filesize ба post_max_size-ийн бага нь), КБ-аар */
    private function uploadLimitKb(): int
    {
        $toKb = function (string $value): int {
            $value = trim($value);
            $unit = strtolower(substr($value, -1));
            $n = (int) $value;

            return match ($unit) {
                'g' => $n * 1024 * 1024,
                'm' => $n * 1024,
                'k' => $n,
                default => (int) ($n / 1024),
            };
        };

        return max(1, min($toKb(ini_get('upload_max_filesize')), $toKb(ini_get('post_max_size'))));
    }

    /**
     * Файл серверийн post_max_size-ээс хэтэрвэл PHP хүсэлтийг бүхэлд нь
     * хоослодог — Laravel "файл заавал" гэж ойлгомжгүй алдаа өгнө.
     * Үүнийг ялгаж, жинхэнэ шалтгааныг хэлнэ.
     */
    private function guardPostSize(Request $request): void
    {
        $length = (int) $request->server('CONTENT_LENGTH');

        if ($length > 0 && $request->all() === [] && $request->allFiles() === []) {
            $mb = round($this->uploadLimitKb() / 1024, 1);

            throw ValidationException::withMessages([
                'file' => "Файл хэт том байна. Энэ сервер дээр дээд тал нь {$mb} MB хэмжээтэй файл оруулах боломжтой.",
            ]);
        }
    }

    /** Огноог өгөгдлийн сангийн date баганад тохирох хэлбэрт оруулна */
    private function normalizeDate(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : Carbon::parse($value)->toDateString();
    }

    /** Талбаруудын монгол нэр — алдааны мэдэгдэл ойлгомжтой болгоно */
    private function attributes(): array
    {
        return [
            'file' => 'Файл',
            'title' => 'Файлын нэр',
            'date' => 'Баталсан огноо',
            'number' => 'Дугаар',
            'folder_id' => 'Хавтас',
            'menu_id' => 'Цэс',
        ];
    }

    private function messages(): array
    {
        $mb = round($this->uploadLimitKb() / 1024, 1);

        return [
            'file.mimes' => 'Зөвшөөрөгдөх төрөл: '.str_replace(',', ', ', self::ALLOWED).'.',
            'file.max' => "Файл хэт том байна. Дээд хэмжээ {$mb} MB.",
            'date.date' => 'Огноог "2026-01-15" хэлбэрээр оруулна уу.',
            'file.required' => 'Файлаа сонгоно уу.',
            'title.required' => 'Файлын нэрийг бичнэ үү.',
            'folder_id.exists' => 'Сонгосон хавтас олдсонгүй.',
            'menu_id.exists' => 'Сонгосон цэс олдсонгүй.',
        ];
    }

    public function index()
    {
        $folders = Folder::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort')
            ->get();
        return view('admin.files.index', compact('folders'));
    }

    public function create()
    {
        $folders = Folder::all();
        $menus   = Menu::whereNull('parent_id')
            ->where('active',1)
            ->with('children.children.children')
            ->orderBy('sort')
            ->get();

        return view('admin.files.create', compact('folders','menus'));
    }

    public function store(Request $request)
    {
        $this->guardPostSize($request);

        $validated = $request->validate([
            'file' => 'required|file|mimes:'.self::ALLOWED.'|max:'.$this->uploadLimitKb(),
            'title' => 'required|string|max:255',
            'folder_id' => 'nullable|exists:folders,id',
            'menu_id' => 'nullable|exists:menus,id',
            'date' => 'nullable|date',
            'number' => 'nullable|string|max:255',
        ], $this->messages(), $this->attributes());

        $uploaded = $request->file('file');
        $path = $uploaded->store('files', 'public');

        // 3️⃣ DB-д хадгалах
        $file = File::create([
            'title'     => $validated['title'],
            'path'      => $path,
            // Клиентийн мэдэгдсэн төрөлд найдахгүй — агуулгаас нь тодорхойлно
            'mime_type' => $uploaded->getMimeType() ?: $uploaded->getClientMimeType(),
            'size'      => $uploaded->getSize(),
            'folder_id' => ($validated['folder_id'] ?? null) ?: null, // хоосон мөрийг null болгоно (bigint багана)
            'menu_id'   => ($validated['menu_id'] ?? null) ?: null,
            'date'      => $this->normalizeDate($validated['date'] ?? null),
            'number'    => $validated['number'] ?? null,
        ]);

        // 4️⃣ AJAX response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'file' => [
                    'id' => $file->id,
                    'title' => $file->title,
                    'path' => $file->path,
                    'mime_type' => $file->mime_type,
                    'size' => $file->size,
                    'created_at' => $file->created_at->format('Y-m-d H:i:s'),
                ]
            ]);
        }

        // 5️⃣ Энгийн submit
        return redirect()->route('admin.folders.index')->with('success', 'Файл хадгалагдлаа');
    }

    public function show(File $file)
    {
        return view('admin.files.show', compact('file'));
    }

    public function update(Request $request, File $file)
    {
        $this->guardPostSize($request);

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'date'      => 'nullable|date',
            'number'    => 'nullable|string|max:255',
            'folder_id' => 'nullable|exists:folders,id',
            'menu_id'   => 'nullable|exists:menus,id',
            'file'      => 'nullable|file|mimes:'.self::ALLOWED.'|max:'.$this->uploadLimitKb(),
        ], $this->messages(), $this->attributes());

        $data = [
            'title'     => $validated['title'],
            'date'      => $this->normalizeDate($validated['date'] ?? null),
            'number'    => $validated['number'] ?? null,
            'folder_id' => ($validated['folder_id'] ?? null) ?: null,  // хоосон мөрийг null болгоно (bigint багана)
            'menu_id'   => ($validated['menu_id'] ?? null) ?: null,
        ];

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');

            if ($file->path && Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
            }

            $data['path']      = $uploaded->store('files', 'public');
            $data['mime_type'] = $uploaded->getMimeType() ?: $uploaded->getClientMimeType();
            $data['size']      = $uploaded->getSize();
        }

        $file->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'file' => [
                    'id'        => $file->id,
                    'title'     => $file->title,
                    'path'      => $file->path,
                    'mime_type' => $file->mime_type,
                    'size'      => $file->size,
                    'folder_id' => $file->folder_id,
                    'menu_id'   => $file->menu_id,
                    'date'      => $file->date,
                    'number'    => $file->number,
                ],
            ]);
        }

        return redirect()->route('admin.folders.index')->with('success', 'Файл хадгалагдлаа');
    }

    public function destroy(File $file)
    {
        // 🔥 Storage дээр файл байвал устгана
        if ($file->path && Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        $file->delete();
        return response()->json([
            'success' => true,
            'message' => 'Файл устгагдлаа',
            'file_id' => $file->id
        ]);
    }

    public function moveFile(Request $request, File $file)
    {
        $request->validate([
            'folder_id' => 'nullable|exists:folders,id'
        ]);

        $file->update([
            'folder_id' => $request->folder_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Файл амжилттай зөөгдлөө'
        ]);
    }
}

