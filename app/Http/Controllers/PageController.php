<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupItem;
use App\Models\Menu;
use App\Models\News;
use App\Models\Section;

class PageController extends Controller
{
    public function menu($slug)
    {
        $menu = Menu::where('url', $slug)->where('active', 1)->first();

        // dd($menu);

        if (!$menu) {
            $parts = explode('/', $slug);
        
            if(count($parts) == 2){
                $parentSlug = $parts[0];
                $childSlug  = $parts[1];
        
                $menu = Menu::where('url', $childSlug)
                    ->whereHas('parent', function($q) use ($parentSlug) {
                        $q->where('url', $parentSlug);
                    })
                    ->first();
            }
        }
        
        $files = collect();

        // ⛔ MENU ОЛДООГҮЙ БОЛ ЭНД ДУУСНА
        if (!$menu) {
            abort(404);
        }

        $parentMenu = $menu->parent;

        switch ($menu->type) {

            case 'news':
                $news = News::listable()
                ->where('menu_id', $menu->id)
                ->orderBy('publish_at','desc')
                ->paginate(10);

                return view('news.index', compact('menu','news'));

            case 'files':
                $files = File::where('menu_id', $menu->id)
                ->orderByRaw('date IS NULL, date DESC')
                ->orderByDesc('id')
                ->get();

                return view('files.index', compact('menu', 'parentMenu', 'files'));

            case 'page':
                $menu->load([
                    'groups.items.file' // 🔥 FileManager холбоо
                ]);
                // $menu->load('groups.items.file');
                
                // Ажилчдын эрэмбийг employees() хамаарал өөрөө (order, id)-гаар
                // тогтоодог. Энд дахин orderBy('order') бичих нь тэнцүү утгатай
                // мөрүүдийн id-гийн таслагчийг алдагдуулах эрсдэлтэй.
                $department = Department::with('employees')
                ->where('menu_id', $menu->id)
                ->where('is_active', 1)
                ->latest()
                ->first();
                return view('pages.show', compact('menu', 'department'));

            case 'shilen':
                $menuItems = Group::where('menu_id', $menu->id)
                    ->orderBy('sort')
                    ->orderBy('id')
                    ->get();

                // Админы чирэх эрэмбэ "sort" баганад бичигддэг. Өмнө нь
                // "order"-оор эрэмбэлдэг байсан бөгөөд түүнийг хаанаас ч
                // бичдэггүй тул админаас эрэмбэлсэн нь сайтад нөлөөлдөггүй байв.
                $items = GroupItem::with('file')
                    ->whereIn('group_id', $menuItems->pluck('id'))
                    ->orderBy('sort')
                    ->orderBy('id')
                    ->get();

                return view('pages.shilen', compact('menu','menuItems', 'items'));

            case 'custom':
                // Жагсаалтад харуулахгүй мэдээ энэ хуудсыг ч дүүргэхгүй:
                // цэс нь мэдээгүй custom цэстэй адил 404 өгнө.
                $news = News::listable()
                    ->where('menu_id', $menu->id)
                    ->firstOrFail();
            
                return view('pages.custom', compact('menu','news'));

            default:
                abort(404);
        }

    }

    public function fileShow($id)
    {
        $file = File::with('menu.parent')->findOrFail($id);

        $file->increment('views');

        $menu = $file->menu;
        $parentMenu = $menu?->parent;

        return view('files.show', compact('file', 'menu', 'parentMenu'));
    }

    public function departmentShow($id)
    {
        $department = Department::with('menu', 'employees')
            ->where('is_active', 1)
            ->findOrFail($id);

        $menu = $department->menu;

        return view('departments.show', compact(
            'department',
            'menu'
        ));
    }
}

