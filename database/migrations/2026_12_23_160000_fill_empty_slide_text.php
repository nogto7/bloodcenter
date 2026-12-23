<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Хоосон слайдад сайт дээр одоо харагдаж байгаа бичвэрийг бичнэ.
 *
 * Гарчиг, тайлбаргүй слайдад кодод бичсэн нөөц бичвэр гардаг байсан тул
 * админд засах талбар нь хоосон харагдаж, хаанаас гарч байгаа нь
 * мэдэгддэггүй байв. Одоо талбарт байгаа нь яг харагдана, хоосон бол
 * бичвэргүй. Сайтын харагдац өөрчлөгдөхгүйн тулд бичвэрийг талбарт буулгана.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('slider')) {
            return;
        }

        $fallback = [
            'title' => ['home_hero_title', 'Цус бол үйлдвэрлэдэг зүйл биш'],
            'desc' => ['home_hero_lede', 'Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм.'],
        ];

        foreach ($fallback as $column => [$key, $default]) {
            $setting = Schema::hasTable('site_settings')
                ? trim((string) DB::table('site_settings')->where('key', $key)->value('value'))
                : '';

            DB::table('slider')
                ->where(fn ($q) => $q->whereNull($column)->orWhere($column, ''))
                ->update([$column => $setting !== '' ? $setting : $default]);
        }
    }

    /** Буцаахгүй: админ засварласан бичвэрийг устгах эрсдэлтэй. */
    public function down(): void
    {
        //
    }
};
