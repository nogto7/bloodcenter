<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Donor;
use Illuminate\Http\Request;

class AdminDonorController extends Controller
{
    public function index()
    {
        $settings = [];
        foreach (Donor::KEYS as $key) {
            $settings[$key] = SiteSetting::get($key);
        }

        return view('admin.donor.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'donor_lead' => 'nullable|string|max:600',
            // site_settings.value нь TEXT (~64KB)
            'donor_requirements' => 'nullable|string|max:60000',
            'donor_steps' => 'nullable|string|max:4000',
            'donor_phone' => 'nullable|string|max:60',
            'donor_hours' => 'nullable|string|max:200',
            'donor_address' => 'nullable|string|max:300',
        ]);

        foreach (Donor::KEYS as $key) {
            SiteSetting::set($key, $data[$key] ?? null);
        }

        return back()->with('success', 'Донорын буланг хадгаллаа.');
    }
}
