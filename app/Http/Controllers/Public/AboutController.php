<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('public.about', [
            'siteName' => Setting::get('site_name', 'TendaKu'),
            'email' => Setting::get('contact_email', 'halo@tendaku.local'),
            'phone' => Setting::get('contact_phone', '-'),
            'address' => Setting::get('basecamp_address', '-'),
            'hours' => Setting::get('operational_hours', '-'),
            'equipmentCount' => Equipment::query()->where('is_active', true)->count(),
            'packageCount' => Package::query()->where('is_active', true)->count(),
        ]);
    }
}
