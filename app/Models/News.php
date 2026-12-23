<?php

namespace App\Models;

use App\Support\RichText;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'highlight_image',
        'is_active',
        'unlisted',
        'highlight',
        'publish_at',
        'user_id',
        'department_id', // нэмлээ
        'status'        // нэмлээ
    ];
    
    protected $casts = [
        'unlisted' => 'boolean',
        'publish_at' => 'datetime',
    ];

    /**
     * Нийтийн жагсаалтад гарч болох мэдээ.
     *
     * Жагсаалт долоон өөр газраас (нүүр, цэс, донор, мэдээ, sitemap…)
     * үүсдэг тул нөхцөлийг энд нэг удаа бичив: нэгийг нь нэмэхэд
     * нөгөө нь хоцрох эрсдэлгүй.
     *
     * Дэлгэрэнгүй хуудас үүнийг ХЭРЭГЛЭХГҮЙ — QR уншуулсан хүн
     * жагсаалтад байхгүй мэдээг нээж чадах ёстой.
     */
    public function scopeListable($query)
    {
        return $query->where('is_active', 1)->where('unlisted', 0);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function publisher()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    // public function ($query)
    // {
    //     return $query->where('status', 'published')
    //                 ->where('publish_at', '<=', now());
    // }

    /**
     * Редактороос ирсэн HTML-ийг хадгалахын өмнө цэвэрлэнэ.
     *
     * Энэ талбар хуudas дээр {!! !!}-ээр буудаг тул script, on* шинж
     * чанар, танихгүй iframe оруулах боломжийг хаана.
     */
    public function setContentAttribute($value): void
    {
        $this->attributes['content'] = RichText::clean($value);
    }
}
