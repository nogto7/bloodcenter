<?php

namespace App\Http\Controllers;

use App\Support\Thanksgiving;

class ThanksgivingController extends Controller
{
    /** Зөвхөн Талархлын өдөрт зориулсан дэлгэрэнгүй хуудас */
    public function show()
    {
        $page = Thanksgiving::page();
        $items = Thanksgiving::items();

        return view('thanksgiving.show', compact('page', 'items'));
    }
}
