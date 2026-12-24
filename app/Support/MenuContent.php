<?php

namespace App\Support;

use App\Models\Department;
use App\Models\File;
use App\Models\GroupItem;
use App\Models\Menu;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Throwable;

/**
 * Цэсний хуудсанд үзүүлэх агуулга байгаа эсэх.
 *
 * Агуулгагүй цэс сайт дээр дарагдахгүй, sitemap-д орохгүй. Агуулга
 * холбомогц өөрөө идэвхжинэ. Нөхцөл бүр PageController::menu() тухайн
 * төрөлд юу харуулдагтай таарах ёстой.
 *
 * Хүсэлтэд нэг удаа үүсдэг singleton тул цэс бүрт биш, төрөл бүрт нэг
 * query ажиллана.
 */
class MenuContent
{
    /** @var array<string, Menu>|null хаяг => тухайн хаягаар нээгдэх цэс */
    private ?array $bySlug = null;

    /** @var array<string, array<int, true>> */
    private array $filled = [];

    public function has(Menu $menu): bool
    {
        $slug = trim((string) $menu->url, '/ ');

        if ($slug === '') {
            return false;
        }

        // Линк төрлийн цэсийг админ өөрөө заасан хаяг руу нь явуулна.
        // /donor, /feedback мэт бэлэн хуудас цэсний агуулгаас хамаарахгүй.
        if ($menu->type === 'url' || ! $this->isMenuPage($slug)) {
            return true;
        }

        // Хоёр цэс ижил хаягтай байж болно: нээгдэх нь эхнийх нь.
        $this->bySlug ??= Menu::where('active', 1)->orderByDesc('id')->get()
            ->keyBy(fn ($m) => trim((string) $m->url, '/ '))->all();
        $target = $this->bySlug[$slug] ?? null;

        return $target !== null && isset($this->filled($target->type)[$target->id]);
    }

    private function isMenuPage(string $slug): bool
    {
        try {
            return Route::getRoutes()->match(Request::create('/'.$slug))->getName() === 'page.menu';
        } catch (Throwable) {
            return false;
        }
    }

    /** Тухайн төрлийн агуулгатай цэсүүдийн id */
    private function filled(?string $type): array
    {
        return $this->filled[(string) $type] ??= (match ($type) {
            'news', 'custom' => News::listable()->whereNotNull('menu_id')->distinct()->pluck('menu_id'),
            'files' => File::whereNotNull('menu_id')->distinct()->pluck('menu_id'),
            // Хуудас хамгийн сүүлийн идэвхтэй албыг, зурагтай үед л харуулна
            'page' => Department::where('is_active', 1)->latest()->get(['id', 'menu_id', 'cover_image', 'created_at'])
                ->unique('menu_id')->filter(fn ($d) => ! empty($d->cover_image))->pluck('menu_id'),
            'shilen' => GroupItem::join('groups', 'groups.id', '=', 'group_items.group_id')
                ->distinct()->pluck('groups.menu_id'),
            default => collect(),
        })->mapWithKeys(fn ($id) => [(int) $id => true])->all();
    }
}
