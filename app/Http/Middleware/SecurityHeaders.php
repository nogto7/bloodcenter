<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Хөтчид зориулсан аюулгүй байдлын толгой.
 *
 * Apache-ийн тохиргоо хөндөхгүйгээр хариу бүрт нэмэгдэнэ.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Сайт iframe дотор ачаалагдахаас сэргийлнэ (clickjacking)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Хөтөч файлын төрлийг таамаглахгүй: .txt-г HTML мэт ажиллуулахгүй
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Гадагш очих хүсэлтэд бүтэн зам дамжуулахгүй
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Шаардлагагүй төхөөрөмжийн эрхийг хаана
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=(), usb=()'
        );

        // HTTPS-ээр ирсэн үед л HSTS. Эхний жилийн дараа preload нэмж болно.
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // PHP-ийн хувилбар задруулахгүй. PHP өөрөө SAPI түвшинд нэмдэг тул
        // Laravel-ийн толгойн жагсаалтаас хасахад хангалтгүй.
        $response->headers->remove('X-Powered-By');

        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $response;
    }
}
