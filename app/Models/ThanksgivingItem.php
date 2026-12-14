<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanksgivingItem extends Model
{
    use HasFactory;

    protected $table = 'thanksgiving_items';

    protected $fillable = [
        'event_id',
        'type',
        'title',
        'subtitle',
        'organization',
        'description',
        'image',
        'link',
        'sort',
        'is_active',
    ];

    protected $casts = [
        'event_id' => 'integer',
        'sort' => 'integer',
        'is_active' => 'boolean',
    ];

    /** Талархлын өдрийн хуудасны дэд хэсгүүд */
    public static function types(): array
    {
        return [
            'program'  => 'Хөтөлбөр (цаг, үйл ажиллагаа)',
            'honoree'  => 'Талархал хүртэгч',
            'video'    => 'Видео (YouTube линк)',
            'gallery'  => 'Зургийн цомог',
        ];
    }

    public static function typeLabel(?string $type): string
    {
        return static::types()[$type] ?? '-';
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(ThanksgivingEvent::class, 'event_id');
    }

    public function scopeOfEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    /**
     * Редактороос ирсэн HTML-ийг хадгалахын өмнө цэвэрлэнэ.
     *
     * Энэ талбар хуudas дээр {!! !!}-ээр буудаг тул script, on* шинж
     * чанар, танихгүй iframe оруулах боломжийг хаана.
     */
    public function setDescriptionAttribute($value): void
    {
        $this->attributes['description'] = RichText::clean($value);
    }
}
