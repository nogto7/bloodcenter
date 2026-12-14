<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    protected $fillable = [
        'title','path','mime_type','size','folder_id','menu_id','date','number'
    ];

    protected static function booted()
    {
        static::deleting(function ($file) {
            // Файлууд "public" дискэнд хадгалагддаг. Өмнө нь анхдагч
            // ("local") дискээс хайдаг байсан тул энэ дэгээ хэзээ ч
            // ажилладаггүй, устгасан файлын биет хуулбар үлддэг байв.
            if ($file->path && Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
            }
        });
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}

