<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $eligible = Booking::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereDoesntHave('reviews')
            ->with('items.equipment')
            ->latest()
            ->get();

        $myReviews = Review::query()
            ->where('user_id', $user->id)
            ->with('equipment')
            ->latest()
            ->paginate(10);

        return view('user.reviews', compact('eligible', 'myReviews'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'equipment_id' => ['required', 'exists:equipment,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = Booking::query()
            ->where('user_id', $request->user()->id)
            ->where('id', $validated['booking_id'])
            ->firstOrFail();

        if ($booking->status->value !== 'completed') {
            return back()->with('error', 'Hanya booking selesai yang bisa diulas.');
        }

        if ($booking->reviews()->where('equipment_id', $validated['equipment_id'])->exists()) {
            return back()->with('error', 'Alat ini sudah Anda ulas pada booking tersebut.');
        }

        $ownsItem = $booking->items()->where('equipment_id', $validated['equipment_id'])->exists();

        if (! $ownsItem) {
            return back()->with('error', 'Alat bukan bagian dari booking ini.');
        }

        Review::query()->create([
            'user_id' => $request->user()->id,
            'booking_id' => $booking->id,
            'equipment_id' => $validated['equipment_id'],
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        Activity::log('review.create', 'Review', $booking->id, [
            'equipment_id' => $validated['equipment_id'],
            'rating' => $validated['rating'],
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
