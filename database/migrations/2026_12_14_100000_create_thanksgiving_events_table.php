<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Талархлын өдрийг жил бүрийн арга хэмжээ болгоно.
 *
 * Өмнө нь ганц арга хэмжээ site_settings дотор түлхүүр бүрээр хадгалагддаг
 * байсан. Одоо арга хэмжээ бүр өөрийн мөртэй, дэд зүйлс нь event_id-гаар
 * холбогдоно. Хуучин мэдээлэл эхний арга хэмжээ болж шилжинэ.
 */
return new class extends Migration
{
    /** site_settings дотор байсан түлхүүр => шинэ багана */
    private const MAP = [
        'thanksgiving_mode' => 'mode',
        'thanksgiving_badge' => 'badge',
        'thanksgiving_title' => 'title',
        'thanksgiving_short_desc' => 'short_desc',
        'thanksgiving_event_date' => 'event_date',
        'thanksgiving_event_time' => 'event_time',
        'thanksgiving_location' => 'location',
        'thanksgiving_image' => 'image',
        'thanksgiving_content' => 'content',
        'thanksgiving_contact' => 'contact',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('thanksgiving_events')) {
            Schema::create('thanksgiving_events', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('year')->index();
                $table->string('slug')->unique();
                $table->string('title')->nullable();
                $table->string('badge')->nullable();
                $table->string('short_desc', 500)->nullable();
                $table->date('event_date')->nullable();
                $table->string('event_time')->nullable();
                $table->string('location', 300)->nullable();
                $table->string('image')->nullable();
                $table->text('content')->nullable();
                $table->string('contact', 300)->nullable();
                $table->string('mode', 20)->default('past');
                // Нүүр хуудас болон /talarkhal дээр энэ арга хэмжээ гарна
                $table->boolean('is_featured')->default(false);
                // Нийтэд харагдана
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('thanksgiving_items', 'event_id')) {
            Schema::table('thanksgiving_items', function (Blueprint $table) {
                $table->unsignedBigInteger('event_id')->nullable()->after('id')->index();
            });
        }

        $this->migrateExisting();
    }

    /**
     * Хуучин ганц арга хэмжээг эхний мөр болгож шилжүүлнэ.
     * Арга хэмжээ аль хэдийн байвал юу ч хийхгүй.
     */
    private function migrateExisting(): void
    {
        if (DB::table('thanksgiving_events')->exists()) {
            return;
        }

        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $saved = DB::table('site_settings')
            ->whereIn('key', array_merge(array_keys(self::MAP), ['thanksgiving_active']))
            ->pluck('value', 'key')
            ->all();

        $hasContent = false;
        foreach (self::MAP as $key => $column) {
            if (trim((string) ($saved[$key] ?? '')) !== '') {
                $hasContent = true;
                break;
            }
        }

        // Бөглөсөн зүйл ч, дэд зүйл ч байхгүй бол шилжүүлэх юм алга
        $orphanItems = DB::table('thanksgiving_items')->whereNull('event_id')->count();
        if (! $hasContent && $orphanItems === 0) {
            return;
        }

        $row = ['mode' => 'past'];
        foreach (self::MAP as $key => $column) {
            $value = $saved[$key] ?? null;
            $row[$column] = ($value !== null && trim((string) $value) !== '') ? $value : null;
        }

        if (! in_array($row['mode'], ['past', 'upcoming'], true)) {
            $row['mode'] = 'past';
        }

        $date = $row['event_date'];
        $year = ($date && preg_match('/^(\d{4})/', (string) $date, $m))
            ? (int) $m[1]
            : (int) date('Y');

        $row['year'] = $year;
        $row['slug'] = (string) $year;
        $row['is_featured'] = true;
        $row['is_published'] = true;
        $row['created_at'] = now();
        $row['updated_at'] = now();

        // Огноо хоосон бол DATE баганад null үлдээнэ
        if ($row['event_date'] !== null && ! preg_match('/^\d{4}-\d{2}-\d{2}/', (string) $row['event_date'])) {
            $row['event_date'] = null;
        }

        $eventId = DB::table('thanksgiving_events')->insertGetId($row);

        // Эзэнгүй дэд зүйлсийг тэр арга хэмжээнд хамааруулна
        DB::table('thanksgiving_items')->whereNull('event_id')->update(['event_id' => $eventId]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('thanksgiving_items', 'event_id')) {
            Schema::table('thanksgiving_items', function (Blueprint $table) {
                $table->dropColumn('event_id');
            });
        }

        Schema::dropIfExists('thanksgiving_events');
    }
};
