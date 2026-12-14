<?php

namespace App\Support;

/**
 * Редактороос ирсэн HTML-ийг цэвэрлэнэ.
 *
 * Мэдээ, танилцуулга зэрэг агуулгыг хуудсанд {!! !!}-ээр шууд буулгадаг.
 * Редакторын эрхтэй хэрэглэгч script оруулбал сайтад зочилсон бүх хүн,
 * тэр дундаа админ дээр ажиллана (хадгалагдсан XSS). Үүнээс сэргийлнэ.
 */
class RichText
{
    /** Зөвшөөрөх видео, газрын зургийн хост */
    private const ALLOWED_FRAME_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
        'player.vimeo.com',
        'www.google.com',
        'maps.google.com',
    ];

    public static function clean(?string $html): string
    {
        $html = (string) $html;

        if (trim($html) === '') {
            return '';
        }

        // 1. Код ажиллуулдаг таг бүрэн устгана
        $html = preg_replace('#<\s*(script|style|object|embed|applet|base|form)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html);
        $html = preg_replace('#<\s*(script|style|object|embed|applet|base|form|link|meta)\b[^>]*/?>#is', '', $html);

        // 2. on* үйл явдлын шинж чанар (onclick, onerror, onload …)
        $html = preg_replace('#\son[a-z-]+\s*=\s*"[^"]*"#i', '', $html);
        $html = preg_replace("#\son[a-z-]+\s*=\s*'[^']*'#i", '', $html);
        $html = preg_replace('#\son[a-z-]+\s*=\s*[^\s>]+#i', '', $html);

        // 3. javascript:, vbscript:, data: (зураг биш) протокол
        $html = preg_replace('#(href|src|action)\s*=\s*(["\'])\s*(javascript|vbscript)\s*:[^"\']*\2#i', '$1=$2#$2', $html);
        $html = preg_replace('#(href|src)\s*=\s*(["\'])\s*data:(?!image/)[^"\']*\2#i', '$1=$2#$2', $html);

        // 4. iframe зөвхөн зөвшөөрөгдсөн хостоос.
        //    Зөвшөөрсөн нь дараагийн цэвэрлэгээнд баригдахгүйн тулд түр
        //    тэмдэг болгон хадгалж, эцэст нь буцааж тавина.
        $keep = [];

        $html = preg_replace_callback(
            '#<iframe\b[^>]*>(.*?)<\s*/\s*iframe\s*>#is',
            function ($m) use (&$keep) {
                if (preg_match('#src\s*=\s*["\']([^"\']+)["\']#i', $m[0], $src)) {
                    $host = strtolower((string) parse_url(trim($src[1]), PHP_URL_HOST));

                    if ($host !== '' && in_array($host, self::ALLOWED_FRAME_HOSTS, true)) {
                        $key = '<!--rt-frame-'.count($keep).'-->';
                        $keep[$key] = $m[0];

                        return $key;
                    }
                }

                return '';
            },
            $html
        );

        // Үлдсэн бүх iframe — зөвшөөрөгдөөгүй эсвэл хаалтгүй
        $html = preg_replace('#<iframe\b[^>]*>#i', '', $html);
        $html = preg_replace('#<\s*/\s*iframe\s*>#i', '', $html);

        if ($keep !== []) {
            $html = strtr($html, $keep);
        }

        return trim((string) $html);
    }
}
