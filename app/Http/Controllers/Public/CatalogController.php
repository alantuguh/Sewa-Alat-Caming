<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Services\AvailabilityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request, AvailabilityService $availability): View
    {
        $start = $request->query('start_date', now()->toDateString());
        $end = $request->query('end_date', now()->addDays(2)->toDateString());

        $query = Equipment::query()->active()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->integer('category_id'));
        }

        $equipment = $query->orderBy('name')->paginate(12)->withQueryString();

        $availableStock = $availability->availableForMany($equipment->getCollection(), $start, $end);

        return view('public.catalog', [
            'categories' => Category::query()->orderBy('name')->get(),
            'equipment' => $equipment,
            'availableStock' => $availableStock,
            'filters' => [
                'category_id' => $request->query('category_id'),
                'start_date' => $start,
                'end_date' => $end,
            ],
        ]);
    }
}
