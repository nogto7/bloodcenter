<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThanksgivingItem extends Model
{
    use HasFactory;

    protected $table = 'thanksgiving_items';

    protected $fillable = [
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
}
