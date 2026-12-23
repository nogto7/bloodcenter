<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\News;
use App\Support\Thanksgiving;
use Illuminate\Http\Response;

/**
 * sitemap.xml — хайлтын системд хуудсуудаа танилцуулна.
 *
 * Тогтмол файл биш, бодит өгөгдлөөс бүтнэ: шинэ мэдээ нэмэгдэх бүрт
 * гараар засах шаардлагагүй.
 */
class SitemapController extends Controller
{
    /** Кэшлэх хугацаа (секунд) */
    private const TTL = 3600;

    public function index(): Response
    {
        $urls = array_merge(
            $this->staticPages(),
            $this->menuPages(),
            $this->news(),
        );

        // Нэг хаяг хоёр эх сурвалжаас ирж болно (жишээ нь /news нь тогтмол
        // хуудас бас цэс): эхнийхийг нь үлдээж давхардлыг хасна.
        $urls = array_values(array_column($urls, null, 'loc'));

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age='.self::TTL);
    }

    /** Гараар тогтоосон үндсэн хуудсууд */
    private function staticPages(): array
    {
        $pages = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => url('/donor'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/news'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => url('/feedback'), 'priority' => '0.5', 'changefreq' => 'yearly'],
        ];

        // Талархлын өдрийн хуудас зөвхөн админ идэвхжүүлсэн үед
        if (Thanksgiving::page()['active']) {
            $pages[] = ['loc' => url('/talarkhal'), 'priority' => '0.7', 'changefreq' => 'monthly'];
        }

        return $pages;
    }

    /** Цэснээс үүсэх хуудсууд */
    private function menuPages(): array
    {
        $urls = [];

        $menus = Menu::where('active', 1)->get();

        foreach ($menus as $menu) {
            $slug = trim((string) $menu->url, '/');

            // Цэс нь хаягаар шууд нээгддэг: /{slug}. Эцэг цэсийн нэрийг урд
            // нь залгадаггүй тул энд ч залгахгүй.
            // type === 'url' бол гадаад эсвэл түүхий холбоос, алгасна.
            if ($slug === '' || $menu->type === 'url' || $menu->target_blank) {
                continue;
            }

            // "custom" цэс нь өөртөө холбогдсон мэдээгээр харагддаг: мэдээгүй
            // бол хуудас нь 404 өгдөг тул sitemap-д оруулахгүй.
            if ($menu->type === 'custom'
                && ! News::listable()->where('menu_id', $menu->id)->exists()) {
                continue;
            }

            $urls[] = [
                'loc' => url('/'.$slug),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => $menu->updated_at,
            ];
        }

        return $urls;
    }

    /** Нийтлэгдсэн мэдээ */
    private function news(): array
    {
        // listable() нь жагсаалтад харуулахгүй мэдээг хасна: QR-оор
        // тараах мэдээг хайлтын системд өгвөл нуусны учир алдагдана.
        return News::listable()
            ->whereNotNull('slug')
            ->orderByDesc('publish_at')
            ->get(['slug', 'publish_at', 'updated_at'])
            ->map(fn ($n) => [
                'loc' => url('/news/'.$n->slug),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => $n->updated_at ?: $n->publish_at,
            ])
            ->all();
    }
}
