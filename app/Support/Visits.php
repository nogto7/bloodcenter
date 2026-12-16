<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Сайтын хандалтын тоолуур.
 *
 * Хуудас дуудалтаар тоолно — session ч, cookie ч үүсгэхгүй, IP ч
 * хадгалахгүй. Санд үлдэх цорын ганц зүйл нь "аль өдөр хэдэн удаа"
 * гэсэн тоо тул хувь хүний мэдээлэл огт бүртгэгдэхгүй.
 */
class Visits
{
    private const CACHE_KEY = 'site_visits_stats';
    private const TTL = 60;

    /** Тоолуурыг нэг нэмэгдүүлнэ */
    public static function record(): void
    {
        try {
            // Нэг мэдэгдлээр: мөр байхгүй бол үүсгэнэ, байвал нэмнэ.
            // Уншаад-бичих биш тул зэрэг ирсэн хүсэлтүүд бие биенээ дарахгүй.
            DB::statement(
                'INSERT INTO site_visit_days (day, views, created_at, updated_at)
                 VALUES (?, 1, NOW(), NOW())
                 ON DUPLICATE KEY UPDATE views = views + 1, updated_at = NOW()',
                [now()->toDateString()]
            );
        } catch (Throwable $e) {
            // Тоолуур сайтыг унагааж болохгүй. Хүснэгт хараахан
            // үүсээгүй ч бай, сан завгүй ч бай, хуудас хэвийн үйлчилнэ.
        }
    }

    /**
     * Өнөөдөр / 7 хоног / сар / жил / нийт — нэг л асуулгаар.
     *
     * Хуудас бүрт таван тусдаа асуулга явуулахгүйн тулд бүх мужийг
     * нэг SELECT-ээр нийлүүлж, минут тутамд л дахин уншина.
     */
    public static function stats(): array
    {
        return Cache::remember(self::CACHE_KEY, self::TTL, function () {
            $zero = [
                'today' => 0, 'week' => 0, 'month' => 0, 'year' => 0, 'total' => 0,
                'today_trend' => null, 'month_trend' => null,
            ];

            try {
                $today = now()->toDateString();

                $row = DB::selectOne(
                    'SELECT
                        COALESCE(SUM(CASE WHEN day  = ? THEN views END), 0) AS d_today,
                        COALESCE(SUM(CASE WHEN day  = ? THEN views END), 0) AS d_yesterday,
                        COALESCE(SUM(CASE WHEN day >= ? THEN views END), 0) AS d_week,
                        COALESCE(SUM(CASE WHEN day >= ? THEN views END), 0) AS d_month,
                        COALESCE(SUM(CASE WHEN day BETWEEN ? AND ? THEN views END), 0) AS d_prev_month,
                        COALESCE(SUM(CASE WHEN day >= ? THEN views END), 0) AS d_year,
                        COALESCE(SUM(views), 0) AS d_total
                     FROM site_visit_days',
                    [
                        $today,
                        now()->subDay()->toDateString(),     // өчигдөр
                        now()->subDays(6)->toDateString(),   // өнөөдрийг оруулаад 7 хоног
                        now()->subDays(29)->toDateString(),  // өнөөдрийг оруулаад 30 хоног
                        now()->subDays(59)->toDateString(),  // өмнөх 30 хоног: эхлэл
                        now()->subDays(30)->toDateString(),  // өмнөх 30 хоног: төгсгөл
                        now()->subDays(364)->toDateString(), // өнөөдрийг оруулаад 365 хоног
                    ]
                );
            } catch (Throwable $e) {
                return $zero;
            }

            if ($row === null) {
                return $zero;
            }

            return [
                'today' => (int) $row->d_today,
                'week'  => (int) $row->d_week,
                'month' => (int) $row->d_month,
                'year'  => (int) $row->d_year,
                // Суурь тоо зөвхөн нийт дүнд нэмэгдэнэ: тэр нь тоолуур
                // суухаас өмнөх хугацааных тул өдөр, сарын мужид хамаарахгүй.
                'total' => self::baseline() + (int) $row->d_total,

                // Харьцуулах муж нь суурь тоонд хүрч байвал заалт гаргахгүй:
                // бодит хэмжилтийг эзний тогтоосон тоотой жишиж болохгүй.
                'today_trend' => self::measured(now()->subDay())
                    ? self::trend((int) $row->d_today, (int) $row->d_yesterday)
                    : null,
                'month_trend' => self::measured(now()->subDays(59))
                    ? self::trend((int) $row->d_month, (int) $row->d_prev_month)
                    : null,
            ];
        });
    }

    /**
     * Тухайн өдрөөс хойш бүх өгөгдөл бодит хэмжилт үү?
     *
     * Тоолуур 2026-12-15-нд ажиллаж эхэлсэн; түүнээс өмнөх өдрүүд нь
     * эзний тогтоосон суурь тоо тул хоёрыг харьцуулахад хувь нь
     * хандалтын өөрчлөлт биш, суурь тооны зөрүүг л харуулна.
     *
     * Огноог тэмдэглээгүй бол (хуучин суулгац) заалтыг хааж хязгаарлахгүй.
     */
    private static function measured(\Carbon\Carbon $from): bool
    {
        $realFrom = SiteSetting::get('visit_real_from');

        return $realFrom === null || $from->toDateString() >= $realFrom;
    }

    /**
     * Өмнөх үетэйгээ харьцуулсан өөрчлөлт.
     *
     * Өмнөх үе тэг байхад хувь гаргах боломжгүй тул (тэгд хуваах)
     * чиглэлийг нь л хэлээд хувийг хоосон орхино.
     */
    private static function trend(int $now, int $before): array
    {
        if ($now === $before) {
            return ['dir' => 'flat', 'percent' => 0];
        }

        if ($before === 0) {
            return ['dir' => 'up', 'percent' => null];
        }

        return [
            'dir' => $now > $before ? 'up' : 'down',
            'percent' => (int) round(abs($now - $before) / $before * 100),
        ];
    }

    public static function today(): int { return self::stats()['today']; }
    public static function week(): int  { return self::stats()['week']; }
    public static function month(): int { return self::stats()['month']; }
    public static function year(): int  { return self::stats()['year']; }
    public static function total(): int { return self::stats()['total']; }

    /**
     * Тоолуур суухаас өмнөх хандалтын тоо.
     *
     * Сайт 2026-04-01-нээс ажиллаж байгаа тул тоолуур 0-ээс эхэлбэл
     * бодит байдлыг дутуу харуулна. Google Analytics-ээс бодит тоог
     * уншаад админы тохиргоонд бичвэл түүн дээр нэмж тоолно.
     */
    public static function baseline(): int
    {
        return max(0, (int) SiteSetting::get('visit_baseline', '0'));
    }
}
