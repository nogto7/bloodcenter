<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'sort',
        'is_active'
    ];

    /**
     * Редактороос ирсэн HTML-ийг хадгалахын өмнө цэвэрлэнэ.
     *
     * Энэ талбар хуudas дээр {!! !!}-ээр буудаг тул script, on* шинж
     * чанар, танихгүй iframe оруулах боломжийг хаана.
     */
    public function setAnswerAttribute($value): void
    {
        $this->attributes['answer'] = RichText::clean($value);
    }
}
