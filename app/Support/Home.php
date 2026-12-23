<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Models\Slider;

/**
 * Нүүр хуудасны нээлтийн хэсэг ба гурван хурдан холбоос.
 *
 * Нээлтийн гарчиг, тайлбар, зураг, холбоос нь админы "Слайдер" хэсгээс —
 * идэвхтэй эхний мөрөөс уншигдана. Товчны бичиг нь "Нүүр хуудас"
 * хэсгээс. Слайд огт байхгүй бол л доорх анхны утга харагдана: слайдын
 * хоосон талбарыг нөхвөл админд засах юм нь харагдахгүй болно.
 */
class Home
{
    public static function keys(): array
    {
        return ['home_hero_title', 'home_hero_lede', 'home_hero_image', 'home_hero_cta', 'home_hero_cta_url'];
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
        $image = self::pick($slide?->highlight_image, 'home_hero_image', 'images/hero-donor.jpg');

        return [
            'title' => $slide
                ? trim((string) $slide->title)
                : self::pick(null, 'home_hero_title', 'Цус бол үйлдвэрлэдэг зүйл биш'),
            'lede' => $slide
                ? trim((string) $slide->desc)
                : self::pick(
                    null,
                    'home_hero_lede',
                    'Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм.'
                ),
            'image' => $image,
            'is_banner' => self::isBanner($image),
            // style дотор хэвлэгддэг тул хэлбэрийг нь дахин шалгана
            'bg_color' => preg_match('/^#[0-9a-f]{6}$/i', (string) $slide?->bg_color) ? $slide->bg_color : null,
            'cta' => SiteSetting::get('home_hero_cta', 'Донор болох'),
            // Слайдын холбоос хоосон бол товч огт харагдахгүй
            'cta_url' => $slide
                ? trim((string) $slide->url)
                : (string) SiteSetting::get('home_hero_cta_url', ''),
        ];
    }

    /**
     * Өргөн баннер эсэх. Ийм зураг ихэвчлэн өөр дээрээ бичвэртэй тул
     * хагас баганад тайрч дүүргэвэл үг нь тасарна — бүтнээр нь багтаана.
     */
    private static function isBanner(string $image): bool
    {
        $size = is_file(public_path($image)) ? @getimagesize(public_path($image)) : false;

        return $size && $size[1] > 0 && $size[0] / $size[1] >= 2;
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
}
