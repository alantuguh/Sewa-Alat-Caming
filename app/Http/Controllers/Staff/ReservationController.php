<?php

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Enums\CancellationStatus;
use App\Enums\EquipmentCondition;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ConditionReport;
use App\Models\HandoverChecklist;
use App\Models\Payment;
use App\Models\Setting;
use App\Notifications\BookingStatusChanged;
use App\Services\BookingService;
use App\Support\Activity;
use App\Support\StockLedger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $bookingStatus = $status ? BookingStatus::tryFrom($status) : null;
        $q = trim((string) $request->query('q'));

        $bookings = Booking::query()
            ->with('user')
            ->when($bookingStatus, fn ($query, $value) => $query->where('status', $value))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(fn ($sub) => $sub
                    ->where('code', 'like', '%'.$q.'%')
                    ->orWhere('contact_name', 'like', '%'.$q.'%'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tabs = collect([null, 'pending', 'confirmed', 'completed', 'cancelled'])
            ->map(fn ($value) => [
                'value' => $value,
                'label' => $value === null ? 'Semua' : BookingStatus::from($value)->label(),
                'active' => ($status ?? null) === $value,
            ]);

        return view('staff.reservations.index', [
            'bookings' => $bookings,
            'tabs' => $tabs,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function show(string $booking): View
    {
        $detail = Booking::query()
            ->with(['user', 'items.equipment.category', 'payments', 'pendingCancellation', 'cancellationRequest', 'conditionReports.equipment', 'checklist'])
            ->where('code', $booking)
            ->firstOrFail();

        return view('staff.reservations.show', compact('detail'));
    }

    public function confirm(Request $request, string $booking): RedirectResponse
    {
        $detail = Booking::query()->where('code', $booking)->firstOrFail();

        if ($detail->status !== BookingStatus::Pending) {
            return back()->with('error', 'Hanya booking berstatus Menunggu yang bisa dikonfirmasi.');
        }

        $detail->update(['status' => BookingStatus::Confirmed]);

        $labels = $detail->items()->with('equipment')->get()
            ->map(fn ($item) => $item->qty.'x '.($item->equipment?->name ?? 'Alat').' — kondisi baik saat serah terima')
            ->all();

        HandoverChecklist::query()->updateOrCreate(
            ['booking_id' => $detail->id],
            ['items' => $labels, 'checked_at' => null],
        );

        Activity::log('booking.confirm', 'Booking', $detail->id, ['code' => $detail->code]);

        $detail->user->notify(new BookingStatusChanged(
            $detail,
            'booking.confirmed',
            'Reservasi '.$detail->code.' dikonfirmasi. Siapkan diri untuk pengambilan alat.',
        ));

        return back()->with('success', 'Booking '.$detail->code.' dikonfirmasi.');
    }

    public function reject(Request $request, string $booking): RedirectResponse
    {
        $detail = Booking::query()->where('code', $booking)->firstOrFail();

        if ($detail->status !== BookingStatus::Pending) {
            return back()->with('error', 'Hanya booking berstatus Menunggu yang bisa ditolak.');
        }

        if ($detail->payment_status->value === 'paid') {
            return back()->with('error', 'Booking ini sudah lunas. Proses refund dulu sebelum menolaknya.');
        }

        $detail->update(['status' => BookingStatus::Cancelled]);

        Activity::log('booking.reject', 'Booking', $detail->id, ['code' => $detail->code]);

        $detail->user->notify(new BookingStatusChanged(
            $detail,
            'booking.rejected',
            'Reservasi '.$detail->code.' ditolak oleh staff.',
        ));

        return back()->with('success', 'Booking '.$detail->code.' ditolak.');
    }

    public function verifyPayment(Request $request, int $paymentId): RedirectResponse
    {
        $payment = Payment::query()->with('booking')->findOrFail($paymentId);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            app(BookingService::class)
                ->confirmPayment($payment, $request->user(), $validated['notes'] ?? null);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Pembayaran booking '.$payment->booking->code.' diverifikasi. Booking dikonfirmasi.');
    }

    public function rejectPayment(Request $request, int $paymentId): RedirectResponse
    {
        $payment = Payment::query()->with('booking')->findOrFail($paymentId);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        try {
            app(BookingService::class)
                ->rejectPayment($payment, $request->user(), $validated['reason']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Pembayaran booking '.$payment->booking->code.' ditolak. User bisa bayar ulang.');
    }

    public function complete(Request $request, string $booking): RedirectResponse
    {
        $detail = Booking::query()
            ->with(['items.equipment', 'checklist'])
            ->where('code', $booking)
            ->firstOrFail();

        if ($detail->status !== BookingStatus::Confirmed) {
            return back()->with('error', 'Hanya booking berstatus Dikonfirmasi yang bisa diselesaikan.');
        }

        $validated = $request->validate([
            'reports' => ['sometimes', 'array'],
            'reports.*.condition' => ['required', 'in:good,damaged,lost'],
            'reports.*.qty' => ['nullable', 'integer', 'min:1'],
            'reports.*.note' => ['nullable', 'string', 'max:1000'],
            'reports.*.replacement_fee' => ['nullable', 'integer', 'min:0'],
        ]);

        $reports = collect($validated['reports'] ?? []);

        DB::transaction(function () use ($detail, $reports, $request) {
            foreach ($detail->items as $item) {
                $input = $reports->get($item->equipment_id) ?? [];
                $condition = EquipmentCondition::from($input['condition'] ?? 'good');
                $qty = min((int) ($input['qty'] ?? $item->qty), $item->qty);

                ConditionReport::query()->create([
                    'booking_id' => $detail->id,
                    'equipment_id' => $item->equipment_id,
                    'equipment_condition' => $condition,
                    'qty' => $qty,
                    'note' => $input['note'] ?? null,
                    'replacement_fee' => $condition === EquipmentCondition::Good
                        ? 0
                        : (int) ($input['replacement_fee'] ?? $item->equipment?->replacement_cost ?? 0),
                    'reported_by' => $request->user()->id,
                ]);
            }

            if ($detail->checklist) {
                $detail->checklist->update(['checked_at' => now()]);
            }

            $detail->update(['status' => BookingStatus::Completed]);
        });

        Activity::log('booking.complete', 'Booking', $detail->id, ['code' => $detail->code]);

        // Catat pergerakan stok untuk alat rusak/hilang
        foreach ($detail->items as $item) {
            $input = $reports->get($item->equipment_id) ?? [];
            $condition = EquipmentCondition::from($input['condition'] ?? 'good');

            if ($condition === EquipmentCondition::Damaged || $condition === EquipmentCondition::Lost) {
                $qty = min((int) ($input['qty'] ?? $item->qty), $item->qty);
                $type = $condition === EquipmentCondition::Lost ? 'lost' : 'damaged';
                $equipment = $item->equipment;

                if ($equipment && $qty > 0) {
                    $equipment->decrement('total_stock', $qty);
                    $equipment->refresh();
                    StockLedger::record(
                        $equipment,
                        $type,
                        -$qty,
                        $detail->code,
                        'Penyelesaian booking — '.$item->equipment?->name,
                        $request->user()->id,
                    );
                }
            }
        }

        $detail->user->notify(new BookingStatusChanged(
            $detail,
            'booking.completed',
            'Reservasi '.$detail->code.' selesai. Berikan ulasan untuk alat yang Anda sewa.',
        ));

        return back()->with('success', 'Booking '.$detail->code.' ditandai selesai beserta laporan kondisi alat.');
    }

    public function approveCancellation(Request $request, string $booking): RedirectResponse
    {
        $detail = Booking::query()
            ->with('pendingCancellation')
            ->where('code', $booking)
            ->firstOrFail();

        $cancellation = $detail->pendingCancellation;

        if (! $cancellation) {
            return back()->with('error', 'Tidak ada pengajuan pembatalan yang menunggu keputusan.');
        }

        if (! in_array($detail->status->value, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Hanya booking Menunggu atau Dikonfirmasi yang bisa dibatalkan lewat pengajuan.');
        }

        $validated = $request->validate([
            'handled_note' => ['nullable', 'string', 'max:1000'],
            'refund_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $refundPercentage = (int) Setting::get('default_refund_percentage', '0');
        $isPaid = $detail->payment_status === PaymentStatus::Paid;
        $refundAmount = $isPaid ? (int) round($detail->total_price * $refundPercentage / 100) : 0;

        DB::transaction(function () use ($detail, $cancellation, $validated, $refundAmount, $isPaid, $request) {
            $cancellation->update([
                'status' => CancellationStatus::Approved,
                'handled_by' => $request->user()->id,
                'handled_note' => $validated['handled_note'] ?? 'Pengajuan pembatalan disetujui staff.',
                'refund_note' => $isPaid ? ($validated['refund_note'] ?? 'Refund dikirim sesuai persentase pengaturan sistem.') : null,
                'refund_amount' => $refundAmount,
                'handled_at' => now(),
            ]);

            $detail->update([
                'status' => BookingStatus::Cancelled,
                'payment_status' => $isPaid ? PaymentStatus::Refunded : $detail->payment_status,
            ]);
        });

        Activity::log('cancellation.approve', 'Booking', $detail->id, ['code' => $detail->code, 'refund' => $refundAmount]);

        $detail->user->notify(new BookingStatusChanged(
            $detail,
            'cancellation.approved',
            'Pembatalan booking '.$detail->code.' disetujui'.($refundAmount > 0 ? ' dengan refund Rp'.number_format($refundAmount).'.' : '.'),
        ));

        return back()->with('success', 'Pembatalan '.$detail->code.' disetujui'.($refundAmount > 0 ? ' dengan refund Rp'.number_format($refundAmount).'.' : '.'));
    }

    public function rejectCancellation(Request $request, string $booking): RedirectResponse
    {
        $detail = Booking::query()
            ->with('pendingCancellation')
            ->where('code', $booking)
            ->firstOrFail();

        $cancellation = $detail->pendingCancellation;

        if (! $cancellation) {
            return back()->with('error', 'Tidak ada pengajuan pembatalan yang menunggu keputusan.');
        }

        $validated = $request->validate([
            'handled_note' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $cancellation->update([
            'status' => CancellationStatus::Rejected,
            'handled_by' => $request->user()->id,
            'handled_note' => $validated['handled_note'],
            'handled_at' => now(),
        ]);

        Activity::log('cancellation.reject', 'Booking', $detail->id, ['code' => $detail->code]);

        $detail->user->notify(new BookingStatusChanged(
            $detail,
            'cancellation.rejected',
            'Pengajuan pembatalan booking '.$detail->code.' ditolak: '.$validated['handled_note'],
        ));

        return back()->with('success', 'Pengajuan pembatalan '.$detail->code.' ditolak.');
    }
}
