<?php

namespace App\Http\Middleware;

use App\Support\Html;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Редактороор ирсэн HTML-ээс file:/// холбоосыг цэвэрлэнэ.
 *
 * Админаас агуулгыг хуулж аваад Word дээр засаад буцааж наахад Word
 * харьцангуй холбоосыг өөрийн компьютерын зам болгон дахин бичдэг:
 * /storage/files/x.pdf → file:///storage/files/x.pdf. Тэр хаяг сайтад
 * нээгдэхгүй тул дарахад юу ч болдоггүй.
 *
 * Редактор есөн хуудсанд, таван контроллерт тарсан тул цэвэрлэгээг
 * тус бүрт нь бичихийн оронд энд нэг удаа барина: нэгийг нь мартах
 * эрсдэлгүй, цаашид нэмэгдэх маягт ч хамрагдана.
 */
class NormalizeEditorHtml
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return $next($request);
        }

        $input = $request->input();
        $changed = false;

        array_walk_recursive($input, function (&$value) use (&$changed) {
            if (is_string($value) && Html::hasFileScheme($value)) {
                $value = Html::stripFileScheme($value);
                $changed = true;
            }
        });

        if ($changed) {
            $request->merge($input);
        }

        return $next($request);
    }
}
