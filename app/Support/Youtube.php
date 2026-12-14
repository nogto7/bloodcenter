<?php

namespace App\Support;

/**
 * YouTube линк / ID-тай ажиллах туслах.
 * Админ бүтэн линк эсвэл зөвхөн ID аль алиныг нь оруулж болно.
 */
class Youtube
{
    /** Линкнээс 11 тэмдэгтийн бичлэгийн ID-г салгаж авна */
    public static function id(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        // Зөвхөн ID бичсэн тохиолдол
        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $value)) {
            return $value;
        }

        $patterns = [
            '~youtube\.com/watch\?(?:.*&)?v=([A-Za-z0-9_-]{11})~i',
            '~youtu\.be/([A-Za-z0-9_-]{11})~i',
            '~youtube\.com/embed/([A-Za-z0-9_-]{11})~i',
            '~youtube\.com/shorts/([A-Za-z0-9_-]{11})~i',
            '~youtube\.com/live/([A-Za-z0-9_-]{11})~i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value, $m)) {
                return $m[1];
            }
        }

        return null;
    }

    /**
     * Бичлэгийн зураг (thumbnail).
     *
     * hqdefault нь бичлэгийн ЭХНИЙ хэсгээс авсан кадр. Нэг загвараар
     * эхэлдэг цуврал бичлэгийн хувьд бүгд ижил цагаан гарчгийн хуудас
     * болж харагдана. hq2 нь бичлэгийн ДУНД хэсгийн кадр тул бичлэг
     * бүр өөрийн агуулгаар ялгарна.
     *
     * @param  string  $frame  'mid' (анхдагч), 'start', 'end', 'max'
     */
    public static function thumbnail(?string $value, string $frame = 'mid'): ?string
    {
        $id = self::id($value);

        if (! $id) {
            return null;
        }

        $file = match ($frame) {
            'start' => 'hqdefault.jpg',
            'end'   => 'hq3.jpg',
            'max'   => 'maxresdefault.jpg',
            default => 'hq2.jpg',
        };

        return 'https://img.youtube.com/vi/'.$id.'/'.$file;
    }

    /** Үзэх линк */
    public static function watchUrl(?string $value): ?string
    {
        $id = self::id($value);

        return $id ? 'https://www.youtube.com/watch?v='.$id : null;
    }
}
