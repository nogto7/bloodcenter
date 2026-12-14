<?php

namespace App\Support;

use App\Models\ThanksgivingEvent;
use App\Models\ThanksgivingItem;
use Illuminate\Support\Facades\Cache;

/**
 * Талархлын өдрийн арга хэмжээнүүдийг нэг дороос уншина.
 *
 * Арга хэмжээ бүр thanksgiving_events дотор, дэд жагсаалтууд нь
 * thanksgiving_items дотор event_id-гаар холбогдоно.
 *
 * Арга хэмжээ "болж өнгөрсөн" эсвэл "удахгүй болох" эсэхээс хамаарч
 * гарчиг, товч үг, хэсгүүдийн дараалал өөрчлөгдөнө.
 */
class Thanksgiving
{
    public const CACHE_KEY = 'thanksgiving.featured';
    public const CACHE_LIST_KEY = 'thanksgiving.list';

    public const MODE_PAST = ThanksgivingEvent::MODE_PAST;
    public const MODE_UPCOMING = ThanksgivingEvent::MODE_UPCOMING;

    public const DEFAULT_TITLE = 'Талархлын өдөр';

    public static function modes(): array
    {
        return ThanksgivingEvent::modes();
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::CACHE_LIST_KEY);
    }

    /** Нүүр болон /talarkhal дээр гарах арга хэмжээ */
    public static function featured(): ?ThanksgivingEvent
    {
        $id = Cache::remember(
            self::CACHE_KEY,
            300,
            fn () => ThanksgivingEvent::published()
                ->orderByDesc('is_featured')
                ->newest()
                ->value('id')
        );

        return $id ? ThanksgivingEvent::find($id) : null;
    }

    /** Нийтэд харагдах бүх арга хэмжээ, шинэ нь түрүүлж */
    public static function all()
    {
        return ThanksgivingEvent::published()->newest()->get();
    }

    /** Нэг арга хэмжээг хуудсанд хэрэглэх массив болгоно */
    public static function page(?ThanksgivingEvent $event = null): array
    {
        $event ??= self::featured();

        if (! $event) {
            return self::blank();
        }

        $isPast = $event->is_past;
        $title = trim((string) $event->title);
        $badge = trim((string) $event->badge);
        $date = $event->event_date?->format('Y-m-d');

        return [
            'id' => $event->id,
            'slug' => $event->slug,
            'year' => $event->year,
            'active' => (bool) $event->is_published,
            'mode' => $event->mode,
            'is_past' => $isPast,
            'badge' => $badge !== '' ? $badge : ($isPast ? 'Тойм' : 'Арга хэмжээ'),
            'title' => $title !== '' ? $title : self::DEFAULT_TITLE,
            'short_desc' => trim((string) $event->short_desc),
            'event_date' => (string) $date,
            'event_date_label' => self::formatDate($date),
            'date_caption' => $isPast ? 'Болсон өдөр' : 'Болох өдөр',
            'cta' => 'Дэлгэрэнгүй',
            'event_time' => trim((string) $event->event_time),
            'location' => trim((string) $event->location),
            'image' => trim((string) $event->image),
            'content' => (string) $event->content,
            'contact' => trim((string) $event->contact),
            // Арга хэмжээ өнгөрсөн бол видео, зураг нь урд, хөтөлбөр нь хойно
            'section_order' => $isPast
                ? ['honoree', 'video', 'gallery', 'program']
                : ['program', 'honoree', 'video', 'gallery'],
        ];
    }

    /** Арга хэмжээ огт байхгүй үеийн хоосон бүтэц */
    private static function blank(): array
    {
        return [
            'id' => null,
            'slug' => null,
            'year' => null,
            'active' => false,
            'mode' => self::MODE_PAST,
            'is_past' => true,
            'badge' => 'Тойм',
            'title' => self::DEFAULT_TITLE,
            'short_desc' => '',
            'event_date' => '',
            'event_date_label' => '',
            'date_caption' => 'Болсон өдөр',
            'cta' => 'Дэлгэрэнгүй',
            'event_time' => '',
            'location' => '',
            'image' => '',
            'content' => '',
            'contact' => '',
            'section_order' => ['honoree', 'video', 'gallery', 'program'],
        ];
    }

    /** Нүүр хуудасны булан. Нийтлэгдсэн арга хэмжээ байхгүй бол null */
    public static function homeCard(): ?array
    {
        $event = self::featured();

        return $event ? self::page($event) : null;
    }

    /** Нэг арга хэмжээний дэд жагсаалтуудыг төрлөөр нь буцаана */
    public static function items($event = null, bool $onlyActive = true): array
    {
        $eventId = $event instanceof ThanksgivingEvent ? $event->id : $event;

        $result = [];
        foreach (array_keys(ThanksgivingItem::types()) as $type) {
            $result[$type] = collect();
        }

        if (! $eventId) {
            return $result;
        }

        $query = ThanksgivingItem::query()->ofEvent($eventId)->sorted();

        if ($onlyActive) {
            $query->active();
        }

        foreach ($query->get()->groupBy('type') as $type => $rows) {
            if (array_key_exists($type, $result)) {
                $result[$type] = $rows;
            }
        }

        return $result;
    }

    /** YouTube линкнээс бичлэгийн ID-г салгаж авна */
    public static function youtubeId(?string $url): ?string
    {
        return Youtube::id($url);
    }

    /** 2026-12-25 -> "2026 оны 12 дугаар сарын 25" */
    public static function formatDate(?string $date): string
    {
        return MnDate::long($date);
    }
}
