<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class StaticPageController extends Controller
{
    private const PAGES = [
        'syarat-ketentuan' => 'public.static.terms',
        'kebijakan-privasi' => 'public.static.privacy',
    ];

    public function show(string $page): View
    {
        $view = self::PAGES[$page] ?? null;

        if (! $view) {
            abort(404);
        }

        return view($view);
    }
}
