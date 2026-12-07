<?php

namespace App\Http\Controllers\User;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total' => $user->bookings()->count(),
            'upcoming' => $user->bookings()->whereDate('start_date', '>=', today())->whereIn('status', ['pending', 'confirmed'])->count(),
            'ongoing' => $user->bookings()->where('status', BookingStatus::Confirmed->value)
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->count(),
            'completed' => $user->bookings()->where('status', BookingStatus::Completed->value)->count(),
        ];

        return view('user.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recentBookings' => $user->bookings()->latest()->take(6)->get(),
            'nextBooking' => $user->bookings()
                ->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Confirmed->value])
                ->whereDate('start_date', '>=', today())
                ->orderBy('start_date')
                ->first(),
        ]);
    }
}
