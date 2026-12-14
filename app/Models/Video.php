<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\Youtube;

class Video extends Model
{
    use HasFactory;

    protected $table = 'video';

    protected $fillable = [
        'title', 'url', 'is_active'
    ];

    /** url талбарт бүтэн линк бичигдсэн ч ажиллана */
    public function getYoutubeIdAttribute(): ?string
    {
        return Youtube::id($this->url);
    }

    public function getYoutubeThumbnailAttribute(): ?string
    {
        return Youtube::thumbnail($this->url);
    }

    /** hq2 олдоогүй үед (маш богино бичлэг) буцах зураг */
    public function getYoutubeThumbnailFallbackAttribute(): ?string
    {
        return Youtube::thumbnail($this->url, 'start');
    }

    public function getYoutubeWatchUrlAttribute(): ?string
    {
        return Youtube::watchUrl($this->url);
    }
}

