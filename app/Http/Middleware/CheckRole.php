<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Хатуу харьцуулалт: сул харьцуулалт нь role нь null эсвэл тоо
        // байхад гэнэтийн таарал өгөх эрсдэлтэй.
        if (!in_array(Auth::user()->role, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }

}
