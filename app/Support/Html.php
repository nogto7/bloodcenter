<?php

namespace App\Support;

/**
 * Редактороор орж ирсэн HTML-ийн засвар.
 */
class Html
{
    /** Windows-ийн Word "C:" нэмдэг; зөвхөн сайтын өөрийн замыг таньна */
    private const PATTERN = '#\b(href|src)=(["\'])file:///(?:[a-z]:/)?(?=(?:storage|uploads|images|news)/)#i';

    /**
     * href/src доторх file:/// угтварыг арилгана.
     *
     * Дотоод баримтаас хуулж наасан холбоос заримдаа
     * href="file:///storage/files/x.pdf" хэлбэрээр хадгалагддаг. Тэр
     * хаяг зөвхөн бичсэн хүний компьютер дээр утгатай тул сайтад
     * дарахад юу ч нээгдэхгүй. Угтварыг нь авбал /storage/files/x.pdf
     * болж, сайтын өөрийн файл руу зөв заана.
     *
     * Зөвхөн href, src шинжийн дотор ажиллана: энгийн бичвэрт
     * "file:///" гэж бичсэн байвал хөндөхгүй.
     */
    public static function stripFileScheme(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        return preg_replace(
            self::PATTERN,
            '$1=$2/',
            $html
        );
    }

    /** Тухайн бичвэрт засах зүйл байгаа эсэх. */
    public static function hasFileScheme(?string $html): bool
    {
        return $html !== null && $html !== ''
            && preg_match(self::PATTERN, $html) === 1;
    }
}
