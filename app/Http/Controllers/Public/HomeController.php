<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'categories' => Category::query()->withCount(['equipment' => fn ($q) => $q->active()])->orderBy('name')->get(),
            'featuredEquipment' => Equipment::query()->active()->orderBy('id')->take(6)->get(),
            'packages' => Package::query()->with('items.equipment')->orderBy('id')->get(),
            'latestArticles' => Article::query()->published()->orderBy('created_at', 'desc')->take(3)->get(['title', 'slug', 'excerpt', 'created_at']),
            'contact' => [
                'name' => Setting::get('business_name', 'TendaKu'),
                'phone' => Setting::get('business_phone'),
                'email' => Setting::get('business_email'),
                'address' => Setting::get('business_address'),
                'hours' => Setting::get('operational_hours'),
            ],
        ]);
    }
}
