<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function create(): View
    {
        return view('public.track', [
            'booking' => null,
            'code' => null,
        ]);
    }

    public function show(Request $request): View
    {
        $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = strtoupper(trim($request->input('code')));

        $booking = Booking::query()
            ->with(['items.equipment'])
            ->where('code', $code)
            ->first();

        return view('public.track', [
            'booking' => $booking,
            'code' => $code,
        ]);
    }
}
