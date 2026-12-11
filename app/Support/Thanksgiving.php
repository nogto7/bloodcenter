<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Models\ThanksgivingItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Талархлын өдрийн хуудас / нүүрний булангийн агуулгыг нэг дороос уншина.
 * Хуудасны ерөнхий мэдээлэл site_settings дотор, дэд жагсаалтууд
 * thanksgiving_items хүснэгтэд хадгалагдана.
 *
 * Арга хэмжээ "болж өнгөрсөн" эсвэл "удахгүй болох" эсэхээс хамаарч
 * гарчиг, товч үг, хэсгүүдийн дараалал өөрчлөгдөнө.
 */
class Thanksgiving
{
    public const CACHE_KEY = 'thanksgiving.settings';

    public const MODE_PAST = 'past';
    public const MODE_UPCOMING = 'upcoming';

    /** Админаас бөглөгдөх site_settings түлхүүрүүд */
    public const KEYS = [
        'thanksgiving_active',
        'thanksgiving_mode',
        'thanksgiving_badge',
        'thanksgiving_title',
        'thanksgiving_short_desc',
        'thanksgiving_event_date',
        'thanksgiving_event_time',
        'thanksgiving_location',
        'thanksgiving_image',
        'thanksgiving_content',
        'thanksgiving_contact',
    ];

    public const DEFAULT_TITLE = 'Талархлын өдөр';

    public static function modes(): array
    {
        return [
            self::MODE_PAST => 'Болж өнгөрсөн (тойм харуулна)',
            self::MODE_UPCOMING => 'Удахгүй болох (зарлал харуулна)',
        ];
    }

    /** Бүх түлхүүрийг нэг хүсэлтээр уншина */
    public static function raw(): array
    {
        $saved = Cache::remember(
            self::CACHE_KEY,
            300,
            fn () => SiteSetting::whereIn('key', self::KEYS)->pluck('value', 'key')->all()
        );

        return array_merge(array_fill_keys(self::KEYS, null), $saved);
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Нүүр болон дэлгэрэнгүй хуудсанд хэрэглэх нэгдсэн массив */
    public static function page(): array
    {
        $raw = self::raw();

        $mode = (string) $raw['thanksgiving_mode'];
        $mode = array_key_exists($mode, self::modes()) ? $mode : self::MODE_PAST;
        $isPast = $mode === self::MODE_PAST;

        $title = trim((string) $raw['thanksgiving_title']);
        $badge = trim((string) $raw['thanksgiving_badge']);

        return [
            'active' => (string) $raw['thanksgiving_active'] === '1',
            'mode' => $mode,
            'is_past' => $isPast,
            'badge' => $badge !== '' ? $badge : ($isPast ? 'Тойм' : 'Арга хэмжээ'),
            'title' => $title !== '' ? $title : self::DEFAULT_TITLE,
            'short_desc' => trim((string) $raw['thanksgiving_short_desc']),
            'event_date' => trim((string) $raw['thanksgiving_event_date']),
            'event_date_label' => self::formatDate($raw['thanksgiving_event_date']),
            'date_caption' => $isPast ? 'Болсон өдөр' : 'Болох өдөр',
            'cta' => $isPast ? 'Тоймыг үзэх' : 'Дэлгэрэнгүй',
            'event_time' => trim((string) $raw['thanksgiving_event_time']),
            'location' => trim((string) $raw['thanksgiving_location']),
            'image' => trim((string) $raw['thanksgiving_image']),
            'content' => (string) $raw['thanksgiving_content'],
            'contact' => trim((string) $raw['thanksgiving_contact']),
            // Арга хэмжээ өнгөрсөн бол видео, зураг нь урд, хөтөлбөр нь хойно
            'section_order' => $isPast
                ? ['honoree', 'video', 'gallery', 'program']
                : ['program', 'honoree', 'video', 'gallery'],
        ];
    }

    /** Нүүр хуудасны булан. Админ "харуулах"-ыг нь сонгоогүй бол null */
    public static function homeCard(): ?array
    {
        $page = self::page();

        return $page['active'] ? $page : null;
    }

    /** Дэд жагсаалтуудыг төрлөөр нь буцаана */
    public static function items(bool $onlyActive = true): array
    {
        $query = ThanksgivingItem::query()->sorted();

        if ($onlyActive) {
            $query->active();
        }

        $grouped = $query->get()->groupBy('type');

        $result = [];
        foreach (array_keys(ThanksgivingItem::types()) as $type) {
            $result[$type] = $grouped->get($type, collect());
        }

        return $result;
    }

    /**
     * Видеонуудыг байгууллагаар нь бүлэглэнэ.
     * Байгууллага нь хоосон видеонууд "Бусад" бүлэгт орно.
     */
    public static function videosByOrganization(Collection $videos): Collection
    {
        return $videos
            ->groupBy(fn ($item) => trim((string) $item->organization) !== ''
                ? trim($item->organization)
                : 'Бусад');
    }

    /** YouTube линкнээс бичлэгийн ID-г салгаж авна */
    public static function youtubeId(?string $url): ?string
    {
        return Youtube::id($url);
    }

    /** 2026-12-25 -> "2026 оны 12 дугаар сарын 25" */
    public static function formatDate(?string $date): string
    {
        $date = trim((string) $date);

        if ($date === '') {
            return '';
        }

        try {
            $carbon = Carbon::parse($date);
        } catch (\Throwable $e) {
            // Админ чөлөөт текстээр бичсэн байж болно
            return $date;
        }

        return $carbon->year.' оны '.$carbon->month.' дугаар сарын '.$carbon->day;
    }
}
