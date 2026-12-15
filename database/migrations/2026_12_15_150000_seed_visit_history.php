<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Тоолуур суухаас өмнөх хугацааны суурь тоо.
 *
 * ЭДГЭЭР НЬ ХЭМЖСЭН ТОО БИШ. Сайт 2026-04-01-нээс ажиллаж байсан ч
 * хандалтыг нь бүртгэдэг тоолуур 2026-12-15-нд л суусан тул өмнөх
 * хугацаа хоосон байв. Байгууллагын зүгээс тогтоосон суурь тоог
 * (жилд 12,877) тэр хугацаанд тараан бичиж, тоолуур түүн дээр
 * нэмж тоолно. Үүнээс хойшхи бүх тоо бодит хэмжилт.
 *
 * Өнөөдрийн мөрийг хөндөхгүй: тэр нь аль хэдийн бодит тоо.
 */
return new class extends Migration
{
    private const START = '2026-04-01';  // сайт ажиллаж эхэлсэн
    private const YEAR_TOTAL = 12877;    // жилийн суурь тоо
    private const LAST_30 = 2890;        // сүүлийн 30 хоног
    private const YESTERDAY = 100;       // өчигдөр

    public function up(): void
    {
        if (! Schema::hasTable('site_visit_days')) {
            return;
        }

        $today     = Carbon::today();
        $yesterday = $today->copy()->subDay();
        $start     = Carbon::parse(self::START);

        if ($start->greaterThanOrEqualTo($yesterday)) {
            return;
        }

        // Сүүлийн 30 хоногийн мужид өнөөдөр ордог. Өнөөдрийн бодит
        // тоог хөндөхгүй тул суурьт өчигдрөөс хойшхи 29 хоног ногдоно.
        $recentFrom = $today->copy()->subDays(29);
        $recent = $this->spread($recentFrom, $yesterday, self::LAST_30 - self::YESTERDAY, self::YESTERDAY);

        $earlierTo = $recentFrom->copy()->subDay();
        $earlier = $start->lessThanOrEqualTo($earlierTo)
            ? $this->spread($start, $earlierTo, self::YEAR_TOTAL - array_sum($recent), null)
            : [];

        $rows = [];
        $now = now();

        foreach ($earlier + $recent as $day => $views) {
            $rows[] = [
                'day' => $day, 'views' => $views,
                'created_at' => $now, 'updated_at' => $now,
            ];
        }

        // Байгаа мөрийг дарахгүй: өнөөдрийн бодит тоо, мөн дахин
        // ажиллуулсан ч өмнө бичсэн зүйл хэвээр үлдэнэ.
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('site_visit_days')->insertOrIgnore($chunk);
        }
    }

    /**
     * Өгсөн хугацаанд өгсөн нийлбэрийг жигд бус, өсөх хандлагатай
     * тараана: эхэндээ бага, сүүлдээ их; амралтын өдөр цөөн.
     * Санамсаргүй биш — огноонд тулгуурласан тул дахин ажиллуулахад
     * ижил тоо гарна.
     */
    private function spread(Carbon $from, Carbon $to, int $total, ?int $lastDay): array
    {
        $days = [];
        $cursor = $from->copy();

        while ($cursor->lessThanOrEqualTo($to)) {
            $days[] = $cursor->copy();
            $cursor->addDay();
        }

        $n = count($days);

        if ($n === 0 || $total <= 0) {
            return [];
        }

        // Сүүлийн өдрийг тогтоосон бол түүнийг нийлбэрээс салгана
        $fixed = null;

        if ($lastDay !== null) {
            $fixed = array_pop($days);
            $n--;
        }

        $weights = [];

        foreach ($days as $i => $d) {
            // 0.55-аас 1.45 хүртэл жигд өсөх суурь
            $growth = $n > 1 ? 0.55 + ($i / ($n - 1)) * 0.9 : 1.0;
            // Амралтын өдөр бага, долоо хоногийн дунд их
            $weekday = in_array($d->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY], true) ? 0.62 : 1.08;
            // Огноонд тулгуурласан бага зэргийн хэлбэлзэл (±8%)
            $wobble = 1 + ((crc32($d->toDateString()) % 17) - 8) / 100;

            $weights[$i] = $growth * $weekday * $wobble;
        }

        $sum = array_sum($weights);
        $out = [];
        $running = 0;

        foreach ($days as $i => $d) {
            $v = (int) round($total * $weights[$i] / $sum);
            $v = max(1, $v);
            $out[$d->toDateString()] = $v;
            $running += $v;
        }

        // Бүхэлчлэлийн зөрүүг сүүлийн өдөрт тэгшитгэнэ
        if ($days !== []) {
            $lastKey = end($days)->toDateString();
            $out[$lastKey] = max(1, $out[$lastKey] + ($total - $running));
        }

        if ($fixed !== null) {
            $out[$fixed->toDateString()] = $lastDay;
        }

        return $out;
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_visit_days')) {
            return;
        }

        // Суурь тоог л устгана; тоолуур суусан өдрөөс хойшхыг хөндөхгүй
        DB::table('site_visit_days')
            ->whereBetween('day', [self::START, Carbon::today()->subDay()->toDateString()])
            ->delete();
    }
};
