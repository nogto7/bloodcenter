<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeQrCode;
use App\Support\Ordering;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminHomeQrController extends Controller
{
    private const DIR = 'uploads/qr';

    public function store(Request $request)
    {
        if (HomeQrCode::count() >= HomeQrCode::MAX) {
            return $this->backToList('error', 'Хамгийн ихдээ '.HomeQrCode::MAX.' QR код оруулна. Нэгийг нь устгаад дахин нэмнэ үү.');
        }

        $data = $this->validated($request, 'required');
        $data['image'] = $this->save($request->file('image'));
        $data['sort'] = Ordering::next(HomeQrCode::class);

        HomeQrCode::create($data);

        return $this->backToList('success', 'QR код нэмэгдлээ');
    }

    public function update(Request $request, HomeQrCode $homeQr)
    {
        $data = $this->validated($request, 'nullable');
        unset($data['image']);
        $old = null;

        if ($request->hasFile('image')) {
            $old = $homeQr->image;
            $data['image'] = $this->save($request->file('image'));
        }

        $homeQr->update($data);
        $this->deleteImage($old);

        return $this->backToList('success', 'QR код шинэчлэгдлээ');
    }

    public function destroy(HomeQrCode $homeQr)
    {
        $homeQr->delete();
        $this->deleteImage($homeQr->image);

        return $this->backToList('success', "«{$homeQr->title}» устгагдлаа");
    }

    private function validated(Request $request, string $imageRule): array
    {
        return $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:300',
            'url' => 'nullable|url:http,https|max:500',
            'image' => $imageRule.'|image|mimes:png,jpg,jpeg,webp|max:4096',
        ], [
            'title.required' => 'Гарчгаа бичнэ үү.',
            'title.max' => 'Гарчиг 120 тэмдэгтээс хэтрэхгүй байна.',
            'description.max' => 'Тайлбар 300 тэмдэгтээс хэтрэхгүй байна.',
            'url.url' => 'Холбоосыг https://… хэлбэрээр бүтнээр нь оруулна уу.',
            'image.required' => 'QR зургаа сонгоно уу.',
            'image.image' => 'QR нь зураг байх ёстой.',
            'image.mimes' => 'QR зураг PNG, JPG эсвэл WebP байна.',
            'image.max' => 'QR зураг 4 MB-аас хэтрэхгүй байна.',
        ]);
    }

    /**
     * Зургийг хэвээр нь хадгална. Бусад зураг шиг JPEG болгож шахвал
     * QR-ийн ирмэг бүдгэрч, уншигдахгүй болох эрсдэлтэй.
     */
    private function save(UploadedFile $file): string
    {
        File::ensureDirectoryExists(public_path(self::DIR));
        $name = Str::random(32).'.'.$file->guessExtension();
        $file->move(public_path(self::DIR), $name);

        return self::DIR.'/'.$name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, self::DIR.'/')) {
            File::delete(public_path($path));
        }
    }

    private function backToList(string $type, string $message)
    {
        return redirect()->to(route('admin.home.index').'#qr')->with($type, $message);
    }
}
