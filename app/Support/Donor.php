<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Донорын буланд харагдах агуулга. Бүгд админаас удирдагдана.
 *
 * Эрүүл мэндийн шалгуурыг (нас, жин, хугацаа) энд бичихгүй —
 * түүнийг зөвхөн төвийн эмнэлгийн мэргэжилтэн админаас оруулна.
 */
class Donor
{
    public const KEYS = [
        'donor_lead',
        'donor_requirements',
        'donor_steps',
        'donor_phone',
        'donor_hours',
        'donor_address',
    ];

    public static function page(): array
    {
        return [
            'lead' => SiteSetting::get('donor_lead'),
            'requirements' => SiteSetting::get('donor_requirements'),
            'steps' => SiteSetting::list('donor_steps'),
            'phone' => SiteSetting::get('donor_phone', '70112857'),
            'hours' => SiteSetting::get('donor_hours', 'Даваа – Баасан, Бямба Ням гарагт амарна'),
            'address' => SiteSetting::get('donor_address'),
        ];
    }
}
