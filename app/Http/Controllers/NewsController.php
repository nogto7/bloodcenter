<?php

namespace App\Http\Controllers;
use App\Models\News;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class NewsController extends Controller
{
    /** Нэг IP-ээс нэг мэдээнд буруу оруулж болох тоо, хүлээх хугацаа */
    private const MAX_FAILS = 10;
    private const FAIL_WINDOW = 600;

    public function index()
    {
        $news = News::listable()
            ->where('status', 'published') // 👈 ЭНЭ ЧУХАЛ
            ->where('publish_at', '<=', now()) // (optional - future post block)
            ->orderBy('publish_at', 'desc')
            ->paginate(15);

        return view('news.index', compact('news'));
    }

    public function show(Request $request, $slug)
    {
        $news = $this->find($slug);

        if (! $news->isLocked()) {
            return view('news.detail', compact('news'));
        }

        $given = (string) $request->session()->get($this->sessionKey($news), '');
        $open = hash_equals($news->accessToken(), $given);

        // Нууц үгтэй агуулга хөтөч, дундын серверт хадгалагдаж үлдэхгүй
        return response()
            ->view($open ? 'news.detail' : 'news.locked', $open ? compact('news') : compact('slug'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function unlock(Request $request, $slug)
    {
        $news = $this->find($slug);
        $page = redirect()->route('news.detail', $slug);

        if (! $news->isLocked()) {
            return $page;
        }

        // Зөвхөн буруу оролдлогыг тоолно: нэг сүлжээнээс олон хүн зэрэг
        // зөв нууц үгээр ороход хаагдах ёсгүй.
        $key = 'news-unlock:'.$news->id.':'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_FAILS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            return $page->withErrors(['access_password' => "Олон удаа буруу оруулсан тул {$minutes} минутын дараа дахин оролдоно уу."]);
        }

        $given = $request->input('access_password');

        if (! is_string($given) || ! hash_equals($news->access_password, $given)) {
            RateLimiter::hit($key, self::FAIL_WINDOW);

            return $page->withErrors(['access_password' => 'Нууц үг буруу байна. Дахин оруулна уу.']);
        }

        $request->session()->put($this->sessionKey($news), $news->accessToken());

        return $page;
    }

    private function find($slug): News
    {
        return News::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    private function sessionKey(News $news): string
    {
        return 'news_access_'.$news->id;
    }
}
