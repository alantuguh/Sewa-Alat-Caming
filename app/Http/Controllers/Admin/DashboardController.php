<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = now()->toDateString();
        $days = collect(range(6, 0))->map(fn (int $i) => now()->subDays($i));

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'staff' => User::whereIn('role', [Role::Staff->value, Role::Admin->value])
                    ->where('is_active', true)
                    ->count(),
                'bookings' => Booking::count(),
                'revenue' => (float) Payment::where('status', PaymentTransactionStatus::Success->value)->sum('amount'),
            ],
            'chart' => [
                'labels' => $days->map(fn ($d) => $d->format('d M'))->values()->all(),
                'data' => $days->map(fn ($d) => (float) Payment::where('status', PaymentTransactionStatus::Success->value)
                    ->whereDate('created_at', $d->toDateString())
                    ->sum('amount'))->values()->all(),
            ],
            'roles' => User::selectRaw('role, COUNT(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'recentBookings' => Booking::query()
                ->with('user')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}
