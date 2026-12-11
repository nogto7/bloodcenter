<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Нүүр хуудасны нээлтийн хэсэг ба гурван хурдан холбоос.
 * Бүх утга админаас удирдагдана.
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
        return [
            'title' => SiteSetting::get('home_hero_title', 'Цус бол үйлдвэрлэдэг зүйл биш'),
            'lede' => SiteSetting::get(
                'home_hero_lede',
                'Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм.'
            ),
            'image' => SiteSetting::get('home_hero_image', 'images/hero-donor.jpg'),
            'cta' => SiteSetting::get('home_hero_cta', 'Донор болох'),
            'cta_url' => SiteSetting::get('home_hero_cta_url', '/donor'),
        ];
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
