<?php

namespace App\Http\Controllers;

use App\Models\HomeQrCode;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\Video;
use App\Models\Faq;
use App\Support\Home as HomeContent;
use App\Support\Thanksgiving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Сайтын үүд хуудас — хэрэглэгч эндээс хэрэгтэй хэсэг рүүгээ сална.
     */
    public function gateway()
    {
        // Шилэн дансны хаягийг админаас солих боломжтой; тохируулаагүй бол анхны утга
        $shilenDans = SiteSetting::get('shilen_dans_url')
            ?: 'https://shilendans.gov.mn/organization/12784';

        return view('gateway', compact('shilenDans'));
    }

    public function index()
    {
        $slides = HomeContent::slides();
        $hero = HomeContent::hero();

        // dd(Auth::check(), Auth::user());
        $sliderNews = Slider::where('active', 1)
            ->latest()
            ->get();

        $latestHighlight = News::listable()
            ->where('highlight', 1)
            ->orderBy('created_at', 'desc')
            ->first();

        $highlightNews = News::listable()
            ->where('highlight', 1)
            ->latest()
            ->first();

            $homeNews = News::listable()->where(function ($q) use ($latestHighlight) {
                $q->where('highlight', 0);
        
                if ($latestHighlight) {
                    $q->orWhere(function ($q2) use ($latestHighlight) {
                        $q2->where('highlight', 1)
                           ->where('id', '!=', $latestHighlight->id);
                    });
                }
            })
            ->whereHas('menu', function ($q) {
                $q->where('type', 'news');
            })
            ->latest('publish_at')
            ->take(5)
            ->get();

        $faqs = Faq::latest()->get();

        $slideVideo = Video::where('is_active', 1)->get();

        // Талархлын өдрийн булан (админ идэвхжүүлээгүй бол null)
        $thanksgiving = Thanksgiving::homeCard();

        // QR булан (админ код нэмээгүй бол харагдахгүй)
        $qrCodes = HomeQrCode::ordered()->take(HomeQrCode::MAX)->get();

        return view('index', compact('slides', 'hero', 'sliderNews', 'highlightNews', 'homeNews', 'faqs', 'slideVideo', 'thanksgiving', 'qrCodes'));
    }
}
