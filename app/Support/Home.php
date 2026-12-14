<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Models\Slider;

/**
 * Нүүр хуудасны нээлтийн хэсэг ба гурван хурдан холбоос.
 *
 * Нээлтийн гарчиг, тайлбар, зураг, холбоос нь админы "Слайдер" хэсгээс —
 * идэвхтэй эхний мөрөөс уншигдана. Товчны бичиг ба гурван булан нь
 * "Нүүр хуудас" хэсгээс. Слайдер хоосон бол доорх анхны утга харагдана.
 */
class Home
{
    /** Хэдэн хурдан холбоос байх вэ */
    public const TILES = 3;

    public static function keys(): array
    {
        $keys = ['home_hero_title', 'home_hero_lede', 'home_hero_image', 'home_hero_cta', 'home_hero_cta_url'];

        for ($i = 1; $i <= self::TILES; $i++) {
            foreach (['title', 'desc', 'label', 'url'] as $field) {
                $keys[] = "home_tile{$i}_{$field}";
            }
        }

        return $keys;
    }

    /** Нэг хүсэлтэд нэг удаа уншина */
    private static ?array $cachedSlides = null;

    /**
     * Нүүрэнд эргэлдэх бүх слайд, дарааллаараа. Идэвхтэй слайд огт
     * байхгүй бол нэг анхны слайд буцаана — нүүр хоосон харагдахгүй.
     */
    public static function slides(): array
    {
        if (self::$cachedSlides !== null) {
            return self::$cachedSlides;
        }

        $rows = Slider::where('active', 1)->orderBy('sort')->orderBy('id')->get();

        return self::$cachedSlides = $rows->isEmpty()
            ? [self::toSlide(null)]
            : $rows->map(fn (Slider $row) => self::toSlide($row))->all();
    }

    /** Эхний слайд — SEO-гийн гарчиг, тайлбар, зураг эндээс */
    public static function hero(): array
    {
        return self::slides()[0];
    }

    /** Админд урьдчилан харуулах эхний слайд */
    public static function slide(): ?Slider
    {
        return Slider::where('active', 1)->orderBy('sort')->orderBy('id')->first();
    }

    private static function toSlide(?Slider $slide): array
    {
        return [
            'title' => self::pick($slide?->title, 'home_hero_title', 'Цус бол үйлдвэрлэдэг зүйл биш'),
            'lede' => self::pick(
                $slide?->desc,
                'home_hero_lede',
                'Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм.'
            ),
            'image' => self::pick($slide?->highlight_image, 'home_hero_image', 'images/hero-donor.jpg'),
            'cta' => SiteSetting::get('home_hero_cta', 'Донор болох'),
            // Слайдын холбоос хоосон бол товч огт харагдахгүй
            'cta_url' => $slide
                ? trim((string) $slide->url)
                : (string) SiteSetting::get('home_hero_cta_url', ''),
        ];
    }

    /** Слайдераас, байхгүй бол тохиргооноос, эс бөгөөс анхны утгаас */
    private static function pick(?string $fromSlide, string $key, string $default): string
    {
        $fromSlide = trim((string) $fromSlide);

        if ($fromSlide !== '') {
            return $fromSlide;
        }

        $setting = trim((string) SiteSetting::get($key));

        return $setting !== '' ? $setting : $default;
    }

    /**
     * Гурван хурдан холбоос. Гарчиггүй нь харагдахгүй.
     */
    public static function tiles(): array
    {
        $defaults = [
            1 => ['Донор болох', 'Шаардлага, цус өгөх явц, ойролцоох цэгүүд.', 'Эхлэх', '/donor'],
            2 => ['Цус хэрэгтэй бол', 'Өвчтөний төлөө цус хүсэх журам, бүрдүүлэх бичиг.', 'Журам харах', ''],
            3 => ['Явуулын цэг', 'Энэ долоо хоногт цус авах баг хаана ажиллах вэ.', 'Хуваарь харах', '/donor'],
        ];

        $tiles = [];

        for ($i = 1; $i <= self::TILES; $i++) {
            [$title, $desc, $label, $url] = $defaults[$i];

            $tile = [
                'title' => SiteSetting::get("home_tile{$i}_title", $title),
                'desc' => SiteSetting::get("home_tile{$i}_desc", $desc),
                'label' => SiteSetting::get("home_tile{$i}_label", $label),
                'url' => SiteSetting::get("home_tile{$i}_url", $url),
            ];

            if ($tile['title'] !== null && $tile['title'] !== '') {
                $tiles[] = $tile;
            }
        }

        return $tiles;
    }
}
