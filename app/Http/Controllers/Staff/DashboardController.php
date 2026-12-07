<?php

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = now()->toDateString();
        $days = collect(range(6, 0))->map(fn (int $i) => now()->subDays($i));

        return view('staff.dashboard', [
            'stats' => [
                'start_today' => Booking::whereDate('start_date', $today)->count(),
                'pending' => Booking::where('status', BookingStatus::Pending->value)->count(),
                'pickups' => Booking::where('status', BookingStatus::Confirmed->value)->whereDate('start_date', $today)->count(),
                'returns' => Booking::where('status', BookingStatus::Confirmed->value)->whereDate('end_date', $today)->count(),
            ],
            'chart' => [
                'labels' => $days->map(fn ($d) => $d->format('d M'))->values()->all(),
                'data' => $days->map(fn ($d) => Booking::whereDate('start_date', $d->toDateString())->count())->values()->all(),
            ],
            'pendingBookings' => Booking::query()
                ->where('status', BookingStatus::Pending->value)
                ->with('user')
                ->latest('created_at')
                ->take(5)
                ->get(),
            'recentBookings' => Booking::query()
                ->with('user')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}
