<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Хүсэлтийн хугацаанд барих бүх тохиргоо */
    private static ?array $loaded = null;

    /**
     * Бүх тохиргоог нэг л удаа уншина.
     *
     * Өмнө нь түлхүүр бүрийг тусад нь Cache-ээс авдаг байсан. CACHE_STORE нь
     * database тул уншилт бүр өөрөө нэг query болж, нэг хуудсанд `cache`
     * ширээ 20 гаруй удаа уншигдаж байв.
     */
    private static function cached(): array
    {
        if (self::$loaded !== null) {
            return self::$loaded;
        }

        return self::$loaded = Cache::remember(
            'site_settings.all',
            300,
            fn () => static::pluck('value', 'key')->all()
        );
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = self::cached()[$key] ?? null;

        return ($value !== null && $value !== '') ? $value : $default;
    }

    /** Тохиргоо өөрчлөгдөхөд кэшээ хаяна */
    public static function flushCache(): void
    {
        self::$loaded = null;
        Cache::forget('site_settings.all');
    }

    /**
     * Редактороор бичигддэг, хуудсанд {!! !!}-ээр буудаг түлхүүрүүд.
     * Эдгээрийг хадгалахын өмнө цэвэрлэнэ.
     */
    private const RICH_TEXT_KEYS = [
        'thanksgiving_content',
        'donor_requirements',
        'donor_intro',
    ];

    public static function set(string $key, ?string $value): void
    {
        if (in_array($key, self::RICH_TEXT_KEYS, true)) {
            $value = RichText::clean($value);
        }

        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::flushCache();
    }

    /**
     * Мөр бүрт нэг утга хадгалсан тохиргоог массив болгож буцаана.
     */
    public static function list(string $key, array $default = []): array
    {
        $value = static::get($key);

        if ($value === null) {
            return $default;
        }

        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value))));

        return $lines !== [] ? $lines : $default;
    }
}
