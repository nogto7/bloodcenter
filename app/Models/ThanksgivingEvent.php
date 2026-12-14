<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Жил бүр болох Талархлын өдрийн арга хэмжээ.
 *
 * Арга хэмжээ бүр өөрийн огноо, агуулга, дэд жагсаалттай. Нүүр хуудас
 * болон /talarkhal дээр "онцолсон" (is_featured) нэг нь гарна.
 */
class ThanksgivingEvent extends Model
{
    use HasFactory;

    protected $table = 'thanksgiving_events';

    public const MODE_PAST = 'past';
    public const MODE_UPCOMING = 'upcoming';

    protected $fillable = [
        'year',
        'slug',
        'title',
        'badge',
        'short_desc',
        'event_date',
        'event_time',
        'location',
        'image',
        'content',
        'contact',
        'mode',
        'is_featured',
        'is_published',
    ];

    protected $casts = [
        'year' => 'integer',
        'event_date' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public static function modes(): array
    {
        return [
            self::MODE_PAST => 'Болж өнгөрсөн (тойм харуулна)',
            self::MODE_UPCOMING => 'Удахгүй болох (зарлал харуулна)',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ThanksgivingItem::class, 'event_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('mode', self::MODE_UPCOMING);
    }

    public function scopePast($query)
    {
        return $query->where('mode', self::MODE_PAST);
    }

    /** Шинэ нь түрүүлж: он буурахаар */
    public function scopeNewest($query)
    {
        return $query->orderByDesc('year')->orderByDesc('id');
    }

    public function getIsPastAttribute(): bool
    {
        return $this->mode !== self::MODE_UPCOMING;
    }

    /**
     * Редактороос ирсэн HTML-ийг хадгалахын өмнө цэвэрлэнэ.
     * Энэ талбар хуудсан дээр {!! !!}-ээр буудаг.
     */
    public function setContentAttribute($value): void
    {
        $this->attributes['content'] = RichText::clean($value);
    }
}
