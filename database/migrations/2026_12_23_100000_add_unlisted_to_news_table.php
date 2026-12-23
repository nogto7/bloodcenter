<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Жагсаалтад харуулахгүй мэдээ.
 *
 * Зарим мэдээг нийтийн жагсаалтад огт гаргалгүй, зөвхөн QR кодоор
 * уншуулсан хүнд нь дэлгэрэнгүйг нь харуулах хэрэгцээ гарсан.
 *
 * Хяналтын төлөв (status) нь is_active-аас автоматаар гардаг тул
 * түүгээр энэ санааг илэрхийлж болохгүй: хянаж баталсан мэдээг
 * "түр хадгалсан" болгон худал тэмдэглэх байв. Иймд тусдаа талбар.
 *
 * Анхны утга 0 — одоо байгаа бүх мэдээ хэвээрээ үлдэнэ.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news')) {
            return;
        }

        if (Schema::hasColumn('news', 'unlisted')) {
            return;
        }

        Schema::table('news', function (Blueprint $table) {
            $table->boolean('unlisted')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'unlisted')) {
            Schema::table('news', function (Blueprint $table) {
                $table->dropColumn('unlisted');
            });
        }
    }
};
