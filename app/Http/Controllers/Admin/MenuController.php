<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Support\Ordering;

class MenuController extends Controller
{
    // List menus
    public function index()
    {
        // Parent-child structure
        $menus = Menu::whereNull('parent_id')
            ->where('active', 1)
            ->orderBy('sort')
            ->with('children.children.children') // дэд цэс + дэдийн дэд цэсийг гүн ачаална
            // ->with(['children' => function ($q) {
            //     $q->orderBy('sort');
            // }])
            // ->paginate(10)
            ->get();
        $types = Menu::types();

        return view('admin.menus.index', compact('menus', 'types'));
    }

    // Show create form
    public function create()
    {
        // Parent menus select хийхэд хэрэг болно
        // $parents = Menu::whereNull('parent_id')->pluck('title', 'id');
        // return view('admin.menus.create', compact('parents'));
        $menus = Menu::where('active', 1)->orderBy('sort')->get(); // object collection

        $types = Menu::types();

        return view('admin.menus.create', compact('menus', 'types'));

    }

    // Save new menu
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'sort' => 'nullable|integer',
            'active' => 'boolean',
            'type' => 'nullable|required|string',
            'target_blank' => 'nullable|boolean',
        ]);

        $data['user_id'] = Auth::id();
        $data['target_blank'] = $request->boolean('target_blank');

        // Дараалал хоосон бол эцэг цэсийнхээ төгсгөлд тавина
        $data['sort'] = $data['sort'] ?? Ordering::next(Menu::class, 'sort', ['parent_id' => $data['parent_id'] ?? null]);

        $menus = Menu::create($data);

        // Линк хоосон бол гарчигнаас автоматаар давхцахгүй слаг үүсгэнэ
        // (үндсэн цэс шиг дэд цэс ч төрлөөс хамаарсан хуудас руу resolve хийгдэхэд хэрэгтэй)
        $this->ensureUrl($menus);

        return response()->json([
            'success' => true,
            'department' => $menus
        ]);

        // return redirect()->route('admin.menus.index')->with('success', 'Цэс нэмэгдлээ');
    }

    // Show edit form
    public function edit(Menu $menu)
    {
        // $parents = Menu::whereNull('parent_id')->where('id', '!=', $menu->id)->pluck('title','id');
        // return view('admin.menus.edit', compact('menu', 'parents'));

        $menus = Menu::where('active', 1)
            ->where('id', '!=', $menu->id) // өөрийгөө parent болгохоос сэргийлнэ
            ->orderBy('sort')
            ->with('children.children.children')
            ->get();

        $types = [
            'news'   => 'Мэдээ',
            'files'  => 'Файл',
            'url'    => 'Линк',
            'shilen' => 'Шилэн',
            'page'   => 'Энгийн хуудас',
            'custom' => 'Тусгай layout',
        ];

        // dd($menus, $types);

        return view('admin.menus.edit', compact('menu', 'menus', 'types'));
    }

    // Update menu
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'sort' => 'nullable|integer',
            'active' => 'boolean',
            'type' => 'required|in:news,files,url,shilen,page,custom',
            'target_blank' => 'nullable|boolean',
        ]);

        $data['target_blank'] = $request->boolean('target_blank');

        $menu->update($data);

        // Линк хоосон бол автоматаар үүсгэнэ
        $this->ensureUrl($menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu шинэчлэгдлээ');
    }

    /**
     * Линк (url) хоосон бол гарчигнаас давхцахгүй слаг үүсгэж хадгална.
     * type=url (гадаад/тусгай линк) дээр хүрэхгүй.
     */
    private function ensureUrl(Menu $menu): void
    {
        if ($menu->type === 'url' || filled($menu->url)) {
            return;
        }

        $base = Str::slug($menu->title) ?: 'menu';
        $menu->url = $base . '-' . $menu->id;
        $menu->save();
    }

    // Delete menu
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('toast', [
                'type' => 'success',
                'message' => 'Цэс амжилттай устгалаа!'
            ]);
    }
}
