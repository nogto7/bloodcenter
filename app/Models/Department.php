<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'title',
        'menu_id',
        'name',
        'description',
        'cover_image',
        'color',
        'is_active',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class)
            ->orderBy('order')
            ->orderBy('id');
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
