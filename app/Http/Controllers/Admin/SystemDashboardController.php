<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class SystemDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $days = collect(range(6, 0))->map(fn (int $i) => now()->subDays($i));
        $roles = User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.system.dashboard', [
            'stats' => [
                'accounts' => User::count(),
                'bookings' => Booking::count(),
                'revenue' => (float) Payment::where('status', PaymentTransactionStatus::Success->value)->sum('amount'),
                'logs' => ActivityLog::count(),
            ],
            'roleChart' => [
                'labels' => collect(Role::cases())->map(fn (Role $role) => $role->label())->values()->all(),
                'data' => collect(Role::cases())->map(fn (Role $role) => (int) ($roles[$role->value] ?? 0))->values()->all(),
                'colors' => ['#38BDF8', '#1F7A4D', '#F59E0B'],
            ],
            'bookingChart' => [
                'labels' => $days->map(fn ($d) => $d->format('d M'))->values()->all(),
                'data' => $days->map(fn ($d) => Booking::whereDate('created_at', $d->toDateString())->count())->values()->all(),
            ],
            'logs' => ActivityLog::with('actor')->orderByDesc('created_at')->take(8)->get(),
        ]);
    }
}
