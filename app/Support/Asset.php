<?php

namespace App\Support;

/**
 * Нийтийн файлын хаягт хувилбарын дугаар залгана.
 *
 * .htaccess нь CSS, JS-д 1 жилийн кэш өгдөг тул файл өөрчлөгдөхөд хаяг нь
 * бас өөрчлөгдөх ёстой. Эс бөгөөс буцаж ирсэн зочин хуучин хувилбарыг
 * харсаар байна.
 */
class Asset
{
    public static function v(string $path): string
    {
        $path = ltrim($path, '/');
        $full = public_path($path);

        $version = is_file($full) ? filemtime($full) : null;

        return '/'.$path.($version ? '?v='.$version : '');
    }
}
