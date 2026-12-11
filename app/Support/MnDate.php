<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class MnDate
{
    /**
     * Огноог монголоор бичнэ: 2026 оны 12 дугаар сарын 4.
     *
     * Задлаж чадахгүй бол (админ чөлөөт текстээр бичсэн байж болно)
     * ирсэн утгыг нь хэвээр буцаана.
     */
    public static function long(?string $date): string
    {
        $date = trim((string) $date);

        if ($date === '') {
            return '';
        }

        try {
            $carbon = Carbon::parse($date);
        } catch (\Throwable $e) {
            return $date;
        }

        return $carbon->year.' оны '.$carbon->month.' дугаар сарын '.$carbon->day;
    }
}
