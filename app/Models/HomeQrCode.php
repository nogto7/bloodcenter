<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Нүүр хуудасны QR булангийн нэг код */
class HomeQrCode extends Model
{
    /** Нүүрэнд зэрэг багтах дээд тоо */
    public const MAX = 4;

    protected $fillable = [
        'title',
        'description',
        'image',
        'url',
        'sort',
    ];

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort')->orderBy('id');
    }
}
