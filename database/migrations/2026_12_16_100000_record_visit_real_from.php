<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Бодит тоолол хэзээ эхэлснийг тэмдэглэнэ.
 *
 * Үүнээс өмнөх өдрүүд нь хэмжилт биш, эзний тогтоосон суурь тоо юм
 * (2026_12_15_150000_seed_visit_history). Хоёрыг хооронд нь харьцуулж
 * хувь гаргах нь утгагүй тул Visits энэ огноог хараад заалтыг нуудаг.
 */
return new class extends Migration
{
    /** Суурь тоо 2026-12-14-өөр тасарсан тул бодит тоолол маргааш нь эхэлсэн */
    private const REAL_FROM = '2026-12-15';

    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        // Аль хэдийн тэмдэглэсэн бол дарж бичихгүй
        if (SiteSetting::get('visit_real_from') !== null) {
            return;
        }

        SiteSetting::set('visit_real_from', self::REAL_FROM);
    }

    public function down(): void
    {
        if (Schema::hasTable('site_settings')) {
            SiteSetting::set('visit_real_from', null);
        }
    }
};
