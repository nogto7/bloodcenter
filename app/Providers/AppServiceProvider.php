<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\News;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        
        Paginator::useBootstrap();
        
        // View::composer('*') нь view бүрт, тэр дундаа @include бүрт ажилладаг.
        // Цэс рекурсив include хийдэг тул нэг хуудсанд ижил query 48 удаа
        // давтагдаж байв. Хүсэлт тутамд нэг л удаа уншиж, дараа нь дахин
        // ашиглана (singleton нь хүсэлтийн хугацаанд амьдарна).
        $this->app->singleton('site.menus', fn () => Menu::whereNull('parent_id')
            ->where('active', 1)
            ->with('children.children.children')
            ->orderBy('sort')
            ->get());

        $this->app->scoped(\App\Support\MenuContent::class);

        // Энэ хэсэг View::composer('*')-оор бүх хуудсанд тараагддаг тул
        // жагсаалтад харуулахгүй мэдээг эндээс ч хасна.
        $this->app->singleton('site.latestNews', fn () => News::listable()
            ->whereHas('menu', fn ($q) => $q->where('type', 'news'))
            ->orderBy('publish_at', 'desc')
            ->latest('publish_at')
            ->take(5)
            ->get());

        View::composer('*', function ($view) {
            $view->with('menus', app('site.menus'));
            $view->with('latestNews', app('site.latestNews'));
        });
    }
}
