<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Str;

/**
 * Хуудас бүрийн хайлтын системд зориулсан мэдээлэл.
 *
 * Хуудас өөрийн гарчиг, тайлбар, зургаа өгөх боломжтой; өгөөгүй бол
 * сайтын анхны утга хэрэглэгдэнэ. Анхны утгууд админаас удирдагдана.
 */
class Seo
{
    /** Сайтын нэр — гарчгийн төгсгөлд залгагдана */
    public const SITE = 'Цус сэлбэлт судлалын үндэсний төв';

    /** Гарчгийн хамгийн тохиромжтой урт (тэмдэгт) */
    private const TITLE_MAX = 60;

    /** Тайлбарын хамгийн тохиромжтой урт (тэмдэгт) */
    private const DESC_MAX = 160;

    /** Үүнээс богино тайлбарыг сайтын тайлбараар нөхнө */
    private const DESC_MIN = 70;

    public static function keys(): array
    {
        return ['seo_description', 'seo_image', 'seo_keywords'];
    }

    /** Сайтын анхны тайлбар */
    public static function siteDescription(): string
    {
        $value = trim((string) SiteSetting::get('seo_description'));

        return $value !== '' ? $value : 'Цус сэлбэлт судлалын үндэсний төв — донорын мэдээлэл, '
            .'цус авах цэг, үйл ажиллагааны мэдээ, ил тод байдал.';
    }

    /** Сайтын анхны хуваалцах зураг */
    public static function siteImage(): string
    {
        $value = trim((string) SiteSetting::get('seo_image'));

        return $value !== '' ? $value : 'images/logo.png';
    }

    /**
     * Хуудасны гарчиг: "Хуудас | Сайт" хэлбэрээр, хэт уртыг таслана.
     */
    public static function title(?string $page = null): string
    {
        $page = trim(self::decode($page));

        if ($page === '') {
            return self::SITE;
        }

        // Сайтын нэр багтах зай үлдээж таслана
        $room = self::TITLE_MAX - mb_strlen(self::SITE) - 3;

        if ($room > 20 && mb_strlen($page) > $room) {
            $page = rtrim(mb_substr($page, 0, $room - 1)).'…';
        }

        return $page.' | '.self::SITE;
    }

    /**
     * Тайлбар: HTML-ээс цэвэрлэж, нэг догол мөр болгон богиносгоно.
     */
    public static function description(?string $raw = null): string
    {
        // Blade-ийн @section('x', $y) хэлбэр утгыг e() хийдэг тул HTML тэмдэгт
        // нь аль хэдийн шифрлэгдсэн ирдэг: эхлээд тайлж, дараа нь таг хасна.
        $text = strip_tags(self::decode($raw));
        $text = trim(preg_replace('/\s+/u', ' ', self::decode($text)));

        // Хэт богино тайлбарыг хайлтын систем ашиггүй гэж үздэг. Хуудасны
        // өөрийн текст хүрэлцэхгүй бол сайтын тайлбараар нөхнө.
        if (mb_strlen($text) < self::DESC_MIN) {
            $site = self::siteDescription();

            $text = $text === ''
                ? $site
                : $text.' — '.$site;
        }

        return Str::limit($text, self::DESC_MAX, '…');
    }

    /**
     * Байгууллагын JSON-LD.
     *
     * Blade дотор биш энд бүтээнэ: "@context" гэсэн түлхүүрийг Blade өөрийн
     * директив гэж уншиж, гаралтыг эвддэг.
     */
    public static function organizationJsonLd(): string
    {
        return self::jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOrganization',
            'name' => self::SITE,
            'alternateName' => 'ЦССҮТ',
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'description' => self::siteDescription(),
            'telephone' => '+976-70112857',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Улаанбаатар',
                'addressCountry' => 'MN',
            ],
            'sameAs' => [
                'https://www.facebook.com/profile.php?id=100064388001679',
                'https://www.youtube.com/@BloodcenterMongolia-le5ti',
            ],
        ]);
    }

    /** Мэдээний JSON-LD */
    public static function articleJsonLd(string $title, ?string $description, ?string $image, $published = null, $modified = null): string
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $title,
            'description' => self::description($description),
            'url' => url()->current(),
            'inLanguage' => 'mn',
            'publisher' => [
                '@type' => 'GovernmentOrganization',
                'name' => self::SITE,
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
            ],
        ];

        if ($image) {
            $data['image'] = [asset($image)];
        }

        if ($published) {
            $data['datePublished'] = $published->toIso8601String();
            $data['dateModified'] = ($modified ?: $published)->toIso8601String();
        }

        return self::jsonLd($data);
    }

    private static function jsonLd(array $data): string
    {
        return (string) json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** HTML тэмдэгтийн шифрийг тайлна */
    private static function decode(?string $value): string
    {
        return html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Breadcrumb JSON-LD.
     *
     * @param  array<int, array{name: string, url: string}>  $trail
     */
    public static function breadcrumbJsonLd(array $trail): string
    {
        $items = [];

        foreach (array_values($trail) as $i => $step) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $step['name'],
                'item' => $step['url'],
            ];
        }

        return self::jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ]);
    }
}
