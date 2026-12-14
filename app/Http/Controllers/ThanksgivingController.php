<?php

namespace App\Http\Controllers;

use App\Models\ThanksgivingEvent;
use App\Support\Thanksgiving;

class ThanksgivingController extends Controller
{
    /** Онцолсон арга хэмжээ */
    public function show()
    {
        return $this->render(Thanksgiving::featured());
    }

    /** Тухайн жилийн арга хэмжээ */
    public function year(int $year)
    {
        $event = ThanksgivingEvent::published()->where('year', $year)->firstOrFail();

        return $this->render($event);
    }

    private function render(?ThanksgivingEvent $event)
    {
        $page = Thanksgiving::page($event);
        $items = Thanksgiving::items($event);

        // Бусад жилүүд рүү шилжих холбоос
        $others = Thanksgiving::all()
            ->when($event, fn ($list) => $list->where('id', '!=', $event->id))
            ->values();

        return view('thanksgiving.show', compact('page', 'items', 'others', 'event'));
    }
}
