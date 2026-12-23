<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Spatie\Permission\Middlewares\RoleOrPermissionMiddleware;
use App\Http\Middleware\CheckRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Web middleware (session, csrf г.м)
        $middleware->web(append: [
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        ]);

        // Аюулгүй байдлын толгойг бүх хариуд нэмнэ
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Word-оос буцааж наасан file:/// холбоосыг хадгалахын өмнө цэвэрлэнэ
        $middleware->web(append: [
            \App\Http\Middleware\NormalizeEditorHtml::class,
        ]);

        // Нийтийн хуудасны хандалтыг тоолно (админ, робот ороогүй)
        $middleware->web(append: [
            \App\Http\Middleware\CountVisit::class,
        ]);

        // 🔐 Role & Permission aliases
        $middleware->alias([
            // 'role' => RoleMiddleware::class,
            'checkRole' => CheckRole::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function ($exceptions) {
        //
    })
    ->create();
