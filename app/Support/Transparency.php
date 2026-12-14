<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * "Шил ажиллагаа" хуудасны мөрүүдийг уншихад ойлгомжтой болгоно.
 *
 * Админ гарчгийн урд хуулийн заалтын дугаарыг бичдэг ("8.4.10 Тендерт...").
 * Түүнийг салган тусдаа багана болгоно. Мөн дугаарыг тоогоор эрэмбэлнэ —
 * бичвэрээр эрэмбэлэхэд 8.4.10 нь 8.4.2-оос урд ордог байв.
 *
 * Холбоос хаашаа хүргэхийг урьдчилж хэлнэ: энэ сайтын хуудас уу,
 * татаж авах бичиг уу, өөр байгууллагын портал уу.
 */
class Transparency
{
    /** Энэ сайт өөрөө */
    private const SITE_HOSTS = ['bloodcenter.mn', 'www.bloodcenter.mn'];

    /** Танил порталуудыг нэрээр нь танина */
    private const PORTALS = [
        'shilendans.gov.mn' => 'Шилэн данс',
        'file.shilen.gov.mn' => 'Шилэн данс',
        'tender.gov.mn' => 'Тендер',
        'user.tender.gov.mn' => 'Тендер',
        'd.parliament.mn' => 'Хуулийн төсөл',
        'iaac.mn' => 'АТГ',
        'legalinfo.mn' => 'Хууль зүйн мэдээлэл',
    ];

    /**
     * Нэг бүлгийн мөрүүдийг бэлтгэнэ.
     *
     * @param  Collection  $items  тухайн бүлгийн GroupItem-ууд
     */
    public static function rows(Collection $items): array
    {
        $rows = [];

        foreach ($items as $item) {
            $row = self::row($item);

            if ($row !== null) {
                $rows[] = $row;
            }
        }

        // Хуулийн заалтын дугаараар эрэмбэлнэ: энэ бол албан дугаарлалт
        // бөгөөд уншигч яг үүнийг хүлээдэг. Бичвэрээр эрэмбэлэхэд 8.4.10
        // нь 8.4.2-оос урд ордог байв. Дугааргүй мөр админы эрэмбээр,
        // бүлгийнхээ төгсгөлд.
        usort($rows, function (array $a, array $b) {
            return [$a['sort_key'], $a['sort'], $a['id']]
               <=> [$b['sort_key'], $b['sort'], $b['id']];
        });

        return $rows;
    }

    private static function row($item): ?array
    {
        [$clause, $title] = self::splitClause((string) $item->title);

        $url = null;
        $kind = 'page';

        // Тайлбар мөр: холбоосгүй, зүгээр л бичвэр. Өмнө нь энэ төрлийг
        // хуудас огт харуулдаггүй байсан тул админаас оруулсан нь алга
        // болдог байв.
        if ($item->type === 'text') {
            $body = trim(strip_tags((string) $item->content));

            if ($title === '' && $body === '') {
                return null;
            }

            return [
                'id' => (int) $item->id,
                'sort' => (int) ($item->sort ?? 0),
                'clause' => $clause,
                'sort_key' => self::sortKey($clause),
                'title' => $title !== '' ? $title : $body,
                'note' => $title !== '' ? $body : '',
                'url' => null,
                'kind' => 'text',
                'badge' => '',
                'external' => false,
                'icon' => 'fa-solid fa-circle-info',
            ];
        }

        if ($item->type === 'link') {
            $url = trim((string) $item->link);
        } elseif (in_array($item->type, ['file', 'image'], true) && $item->file_id) {
            // Файлын бүртгэл устсан бол холбоос 404 өгнө — мөрийг огт харуулахгүй
            if (! $item->file) {
                return null;
            }

            $url = route('file.show', $item->file_id);
            $kind = 'file';

            if ($title === '' && $item->file) {
                [$clause, $title] = self::splitClause((string) $item->file->title);
            }
        }

        if ($url === null || $url === '' || $title === '') {
            return null;
        }

        $host = self::host($url);
        $badge = '';

        if ($kind !== 'file') {
            if ($host !== '' && ! in_array($host, self::SITE_HOSTS, true)) {
                $kind = 'external';
                $badge = self::PORTALS[$host] ?? $host;
            } elseif (self::looksLikeFile($url)) {
                $kind = 'file';
            }
        }

        if ($kind === 'file' && str_ends_with(strtolower(parse_url($url, PHP_URL_PATH) ?? ''), '.pdf')) {
            $badge = 'PDF';
        }

        return [
            'id' => (int) $item->id,
            'sort' => (int) ($item->sort ?? 0),
            'clause' => $clause,
            'sort_key' => self::sortKey($clause),
            'title' => $title,
            'note' => trim(strip_tags((string) $item->content)),
            'url' => $url,
            'kind' => $kind,
            'badge' => $badge,
            'external' => $kind === 'external',
            'icon' => match ($kind) {
                'file' => 'fa-solid fa-download',
                'external' => 'fa-solid fa-arrow-up-right-from-square',
                default => 'fa-regular fa-file-lines',
            },
        ];
    }

    /** "8.4.10 Тендерт..." → ["8.4.10", "Тендерт..."] */
    public static function splitClause(string $text): array
    {
        $text = trim($text);

        if (preg_match('~^(\d+(?:\.\d+)*)[\.\s]+(.+)$~u', $text, $m)) {
            return [$m[1], trim($m[2])];
        }

        return ['', $text];
    }

    /** 8.4.10 → [8, 4, 10]; дугааргүйг хамгийн ард */
    private static function sortKey(string $clause): array
    {
        if ($clause === '') {
            return [PHP_INT_MAX];
        }

        return array_map('intval', explode('.', $clause));
    }

    private static function host(string $url): string
    {
        if (! preg_match('~^https?://~i', $url)) {
            return '';
        }

        return strtolower((string) parse_url($url, PHP_URL_HOST));
    }

    private static function looksLikeFile(string $url): bool
    {
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));

        return str_contains($path, '/storage/files/')
            || str_contains($path, '/file/')
            || (bool) preg_match('~\.(pdf|docx?|xlsx?|pptx?|zip)$~', $path);
    }
}
