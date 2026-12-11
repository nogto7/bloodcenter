<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\BloodSystem;
use App\Support\Donor;

class DonorController extends Controller
{
    /**
     * Донорын булан — цус авах цэг, донорт зориулсан мэдээлэл.
     */
    public function index()
    {
        $page = Donor::page();

        // Цэгүүд дотоод системээс ирнэ. Холболт тохируулаагүй бол хоосон — хуудас хэвийн ажиллана.
        $collectionPoints = BloodSystem::collectionPoints();

        $donorNews = News::where('is_active', 1)
            ->latest()
            ->take(3)
            ->get();

        return view('donor.index', compact('page', 'collectionPoints', 'donorNews'));
    }
}
