<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * "Blood System" дотоод API-тай сервер-сервер харилцана.
 *
 * Браузер энэ API-тай шууд ярихгүй — бүх дуудлага вэб серверээс явна.
 * Ингэснээр дотоод систем интернэтэд гарахгүй, түлхүүр хэрэглэгчид харагдахгүй.
 *
 * Тохиргоогүй үед бүх метод хоосон буцаана — хуудас алдаа өгөхгүй.
 */
class BloodSystem
{
    /** Цус авах цэгийн кэш хугацаа (секунд) */
    private const SITES_TTL = 600;

    /** Нийтэд харуулахыг зөвшөөрсөн талбарууд. Бусад нь (жишээ нь багийн ахлагч) гадагш гарахгүй. */
    private const PUBLIC_SITE_FIELDS = ['name', 'location', 'latitude', 'longitude', 'scheduled_date'];

    public static function configured(): bool
    {
        return (bool) config('bloodsystem.base_url') && (bool) config('bloodsystem.token');
    }

    /**
     * Цус авах цэгүүд (явуулын баг).
     *
     * Зөвхөн идэвхтэй цэгийг, зөвхөн нийтэд зориулсан талбарыг буцаана.
     */
    public static function collectionPoints(): array
    {
        if (! self::configured()) {
            return [];
        }

        return Cache::remember('bloodsystem.collection_points', self::SITES_TTL, function () {
            try {
                $response = Http::withToken(config('bloodsystem.token'))
                    ->timeout(config('bloodsystem.timeout', 5))
                    ->acceptJson()
                    ->get(rtrim(config('bloodsystem.base_url'), '/').'/api/v1/config/mobile-teams');

                if (! $response->successful()) {
                    Log::warning('BloodSystem: цэгийн жагсаалт авч чадсангүй', ['status' => $response->status()]);

                    return [];
                }

                $items = $response->json();
                $items = is_array($items) ? ($items['items'] ?? $items) : [];

                return collect($items)
                    ->filter(fn ($item) => is_array($item) && ($item['is_active'] ?? false))
                    ->map(fn ($item) => array_intersect_key($item, array_flip(self::PUBLIC_SITE_FIELDS)))
                    ->filter(fn ($item) => ! empty($item['name']))
                    ->values()
                    ->all();
            } catch (\Throwable $e) {
                // Дотоод систем унасан ч нийтийн сайт ажиллаж байх ёстой
                Log::warning('BloodSystem: холбогдож чадсангүй', ['error' => $e->getMessage()]);

                return [];
            }
        });
    }

    /** Кэшийг цэвэрлэнэ (админаас гараар шинэчлэхэд) */
    public static function forget(): void
    {
        Cache::forget('bloodsystem.collection_points');
    }
}
