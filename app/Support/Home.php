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

    public static function hero(): array
    {
        $slide = self::slide();

        return [
            'title' => self::pick($slide?->title, 'home_hero_title', 'Цус бол үйлдвэрлэдэг зүйл биш'),
            'lede' => self::pick(
                $slide?->desc,
                'home_hero_lede',
                'Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм.'
            ),
            'image' => self::pick($slide?->highlight_image, 'home_hero_image', 'images/hero-donor.jpg'),
            'cta' => SiteSetting::get('home_hero_cta', 'Донор болох'),
            // Слайд байгаа үед түүний холбоос шийднэ: хоосон бол товч огт
            // харагдахгүй. Өмнө нь /donor руу буцдаг байсан тул админаас
            // холбоосыг нь хоослоод ч товчийг нуух боломжгүй байв.
            'cta_url' => $slide
                ? trim((string) $slide->url)
                : (string) SiteSetting::get('home_hero_cta_url', ''),
        ];
    }

    /** Нээлтэд харагдах слайд: идэвхтэй эхний мөр */
    public static function slide(): ?Slider
    {
        return Slider::where('active', 1)->orderBy('sort')->orderBy('id')->first();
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
