<?php

namespace App\Http\Middleware;

use App\Support\Visits;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Нийтийн хуудасны дуудалтыг тоолно.
 *
 * Хариу бэлэн болсны дараа тоолдог тул 404, дамжуулалт, алдаатай
 * хуудас тоонд орохгүй.
 */
class CountVisit
{
    /** Өөрийгөө танисан робот, шалгагч хэрэгслүүд */
    private const BOTS = '/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|'
        .'embedly|pinterest|vkshare|w3c_validator|headless|lighthouse|'
        .'curl|wget|python-requests|go-http-client|postman|ahrefs|semrush/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldCount($request, $response)) {
            Visits::record();
        }

        return $response;
    }

    private function shouldCount(Request $request, Response $response): bool
    {
        // Зөвхөн хүн хуудас нээсэн тохиолдол
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        // Зөвхөн бүтэн HTML хуудас: зураг, css, json тоонд орохгүй
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }

        // Админы ажил нийтийн тоонд орохгүй
        if ($request->is('admin', 'admin/*', 'login', 'logout', 'password/*')) {
            return false;
        }

        // Өөрийгөө танисан роботыг алгасна. Нийтэд харагдах тоо
        // хайлтын системийн мөлхөгчөөр хөөрөгдөхгүйн тулд.
        $agent = (string) $request->userAgent();

        if ($agent === '' || preg_match(self::BOTS, $agent)) {
            return false;
        }

        return true;
    }
}
