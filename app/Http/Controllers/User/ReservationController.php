<?php

namespace App\Http\Controllers\User;

use App\Enums\BookingStatus;
use App\Enums\CancellationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Setting;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\PricingService;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function __construct(
        private readonly BookingService $bookings,
    ) {}

    public function index(Request $request): View
    {
        $initialItems = $this->resolveInitialItems($request->query('alat'));
        $initialPackageId = $this->resolveInitialPackage($request->query('paket'));

        return view('user.reservation.index', [
            'packages' => Package::query()->with('items.equipment.category')->orderBy('id')->get(),
            'categories' => Category::query()->with(['equipment' => fn ($q) => $q->active()->orderBy('name')])->orderBy('name')->get(),
            'initialItems' => $initialItems,
            'initialPackageId' => $initialPackageId,
        ]);
    }

    /**
     * @return array<int, array{equipment_id: int, qty: int}>
     */
    private function resolveInitialItems(mixed $param): array
    {
        if ($param === null || $param === '') {
            return [];
        }

        $raw = is_array($param) ? $param : explode(',', (string) $param);
        $ids = array_values(array_unique(array_filter(array_map('intval', $raw))));

        if ($ids === []) {
            return [];
        }

        $equipment = Equipment::query()->active()->whereIn('id', $ids)->get();

        return $equipment->map(fn (Equipment $item) => ['equipment_id' => $item->id, 'qty' => 1])->values()->all();
    }

    private function resolveInitialPackage(mixed $param): ?int
    {
        if ($param === null || $param === '') {
            return null;
        }

        $package = Package::query()->withCount('items')->find((int) $param);

        return $package && $package->items_count > 0 ? $package->id : null;
    }

    public function history(Request $request): View
    {
        $status = $request->query('status');
        $bookingStatus = $status ? BookingStatus::tryFrom($status) : null;

        $bookings = $this->ownedBooking($request)
            ->with(['items.equipment', 'cancellationRequest'])
            ->when($bookingStatus, fn ($query, $value) => $query->where('status', $value))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tabs = collect([null, 'pending', 'confirmed', 'completed', 'cancelled'])
            ->map(fn ($value) => [
                'value' => $value,
                'label' => $value === null ? 'Semua' : BookingStatus::from($value)->label(),
                'active' => ($status ?? null) === $value,
            ]);

        return view('user.reservation.history', [
            'bookings' => $bookings,
            'tabs' => $tabs,
            'status' => $status,
        ]);
    }

    public function show(Request $request, string $code): View
    {
        $booking = $this->ownedBooking($request)
            ->with(['items.equipment.category', 'payments', 'cancellationRequest', 'conditionReports.equipment'])
            ->where('code', $code)
            ->firstOrFail();

        return view('user.reservation.show', ['detail' => $booking]);
    }

    public function store(StoreBookingRequest $request): JsonResponse|RedirectResponse
    {
        $lines = $request->normalizeLines();
        $mode = $request->input('mode');

        $fail = function (string $message, string $field = 'items') use ($request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withInput()->withErrors([$field => $message]);
        };

        $package = null;
        if ($mode === 'package') {
            $package = Package::query()->withCount('items')->find($request->integer('package_id'));
            if (! $package || $package->items_count === 0) {
                return $fail('Paket belum tersedia. Pilih paket lain atau alat satuan.');
            }
        }

        if ($mode === 'items' && $lines->isEmpty()) {
            return $fail('Pilih minimal satu alat dan jumlahnya.');
        }

        $booking = $this->bookings->create(
            $request->user(),
            Arr::only($request->validated(), ['start_date', 'end_date', 'contact_name', 'contact_email', 'contact_phone']),
            $lines->all(),
            $package,
        );

        $paymentUrl = route('user.reservation.payment', ['booking' => $booking->code]);

        if ($request->expectsJson()) {
            return response()->json(['redirect' => $paymentUrl]);
        }

        return redirect()->to($paymentUrl);
    }

    public function check(Request $request, AvailabilityService $availability, PricingService $pricing): JsonResponse
    {
        $mode = $request->input('mode', 'items');
        $start = Carbon::parse($request->input('start_date'));
        $end = Carbon::parse($request->input('end_date'));

        if ($end->lt($start)) {
            return response()->json(['error' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.'], 422);
        }

        if ($start->lt(today())) {
            return response()->json(['error' => 'Tanggal mulai tidak boleh di masa lalu.'], 422);
        }

        if ($mode === 'package') {
            $package = Package::query()->with('items.equipment')->find($request->input('package_id'));
            if (! $package) {
                return response()->json(['error' => 'Pilih paket terlebih dahulu.'], 422);
            }

            $pairs = $package->items->map(fn ($item) => [$item->equipment_id, (int) $item->qty]);
            $equipment = $package->items->map(fn ($item) => $item->equipment)->keyBy('id');
            // Tarif paket dihitung sekali per hari, bukan per unit alat (sama dengan BookingService).
            $paymentLines = $package->items
                ->map(fn ($item) => ['daily_rate' => 0, 'deposit_amount' => $item->equipment->deposit_amount, 'qty' => (int) $item->qty])
                ->push(['daily_rate' => $package->daily_rate, 'deposit_amount' => 0, 'qty' => 1]);
            $warnings = [];
            foreach ($pairs as $pair) {
                [$equipmentId, $qty] = $pair;
                $item = $equipment->get($equipmentId);
                $available = $availability->available($item, $start->toDateString(), $end->toDateString());
                if ($available < $qty) {
                    $warnings[] = "Stok {$item->name} hanya tersisa {$available} unit untuk tanggal tersebut.";
                }
            }

            if ($warnings !== []) {
                return response()->json(['error' => implode(' ', $warnings)], 422);
            }

            $quote = $pricing->quote($paymentLines, $start, $end);

            return response()->json([
                'days' => $quote['days'],
                'total_price' => $quote['total_price'],
                'deposit_total' => $quote['deposit_total'],
                'grand_total' => $quote['total_price'] + $quote['deposit_total'],
                'warnings' => $warnings,
            ]);
        }

        $pairs = collect($request->input('items'))
            ->filter(fn ($item) => filled($item['equipment_id'] ?? null) && (int) ($item['qty'] ?? 0) > 0)
            ->map(fn ($item) => [(int) $item['equipment_id'], (int) $item['qty']]);

        if ($pairs->isEmpty()) {
            return response()->json(['error' => 'Pilih alat terlebih dahulu.'], 422);
        }

        $equipment = Equipment::query()
            ->whereIn('id', $pairs->pluck(0))
            ->active()
            ->get()
            ->keyBy('id');

        if ($pairs->pluck(0)->diff($equipment->keys())->isNotEmpty()) {
            return response()->json(['error' => 'Ada alat yang tidak lagi tersedia.'], 422);
        }

        $warnings = [];
        $quoteLines = [];

        foreach ($pairs as $pair) {
            [$equipmentId, $qty] = $pair;
            $item = $equipment->get($equipmentId);

            $available = $availability->available($item, $start->toDateString(), $end->toDateString());
            if ($available < $qty) {
                $warnings[] = "Stok {$item->name} hanya tersisa {$available} unit untuk tanggal tersebut.";

                continue;
            }

            $quoteLines[] = [
                'daily_rate' => $item->daily_rate,
                'deposit_amount' => $item->deposit_amount,
                'qty' => $qty,
            ];
        }

        if ($quoteLines === []) {
            return response()->json(['error' => implode(' ', $warnings)], 422);
        }

        $quote = $pricing->quote($quoteLines, $start, $end);

        return response()->json([
            'days' => $quote['days'],
            'total_price' => $quote['total_price'],
            'deposit_total' => $quote['deposit_total'],
            'grand_total' => $quote['total_price'] + $quote['deposit_total'],
            'warnings' => $warnings,
        ]);
    }

    public function payment(Request $request, string $code): View
    {
        $booking = $this->ownedBooking($request)->where('code', $code)->firstOrFail();

        $booking->load(['items.equipment', 'voucher', 'payments' => fn ($q) => $q->latest()]);

        return view('user.reservation.payment', [
            'booking' => $booking,
            'pendingPayment' => $booking->payments->first(fn ($p) => $p->status->value === 'pending'),
            'lastPayment' => $booking->payments->first(),
        ]);
    }

    public function applyVoucher(Request $request, string $code): RedirectResponse
    {
        $booking = $this->ownedBooking($request)->where('code', $code)->firstOrFail();

        if ($booking->status !== BookingStatus::Pending) {
            return back()->with('error', 'Voucher hanya bisa dipasang sebelum pembayaran.');
        }

        $validated = $request->validate([
            'voucher_code' => ['required', 'string', 'max:40'],
        ]);

        try {
            $this->bookings->applyVoucher($booking, $validated['voucher_code']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Voucher diterapkan. Diskon Rp'.number_format($booking->refresh()->discount_amount).'.');
    }

    public function removeVoucher(Request $request, string $code): RedirectResponse
    {
        $booking = $this->ownedBooking($request)->where('code', $code)->firstOrFail();

        if ($booking->status !== BookingStatus::Pending) {
            return back()->with('error', 'Voucher tidak bisa dilepas setelah pembayaran.');
        }

        $this->bookings->removeVoucher($booking);

        return back()->with('success', 'Voucher dilepas.');
    }

    public function pay(Request $request, string $code): RedirectResponse
    {
        $booking = $this->ownedBooking($request)->where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'method' => ['required', 'in:sandbox,transfer,cash'],
            'proof' => ['required_if:method,transfer', 'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $amount = $booking->payableTotal();

        return match ($validated['method']) {
            'sandbox' => $this->paySandbox($booking, $amount),
            'transfer' => $this->payTransfer($request, $booking, $amount, $validated),
            'cash' => $this->payCash($booking, $amount),
        };
    }

    private function paySandbox(Booking $booking, int $amount): RedirectResponse
    {
        $this->bookings->payWithSandbox($booking, $amount);

        return redirect()
            ->route('user.reservation.payment', ['booking' => $booking->code])
            ->with('success', 'Pembayaran berhasil (simulasi). Booking berhasil dikonfirmasi!');
    }

    private function payTransfer(Request $request, Booking $booking, int $amount, array $validated): RedirectResponse
    {
        $path = $this->storeProof($request->file('proof'));

        $this->bookings->submitTransfer($booking, $path, $amount, $validated['notes'] ?? null);

        return redirect()
            ->route('user.reservation.payment', ['booking' => $booking->code])
            ->with('success', 'Bukti transfer terkirim. Menunggu verifikasi staff.');
    }

    /**
     * Simpan bukti bayar. Filesystem host tertentu (mis. Vercel) read-only —
     * bila gagal menulis file, simpan sebagai data URI base64 di database.
     */
    private function storeProof($file): string
    {
        try {
            $path = $file->store('payments/proofs', 'public');
            if ($path !== false && $path !== null) {
                return $path;
            }
        } catch (\Throwable) {
            // lanjut ke fallback base64
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
    }

    private function payCash(Booking $booking, int $amount): RedirectResponse
    {
        $this->bookings->submitCash($booking, $amount);

        return redirect()
            ->route('user.reservation.payment', ['booking' => $booking->code])
            ->with('success', 'Pembayaran tunai tercatat. Menunggu konfirmasi staff saat pengambilan.');
    }

    public function requestCancellation(Request $request, string $code): RedirectResponse
    {
        $booking = $this->ownedBooking($request)
            ->with('pendingCancellation')
            ->where('code', $code)
            ->firstOrFail();

        if (! in_array($booking->status->value, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Hanya reservasi menunggu atau dikonfirmasi yang bisa diajukan pembatalan.');
        }

        if ($booking->pendingCancellation) {
            return back()->with('error', 'Pengajuan pembatalan masih menunggu keputusan staff.');
        }

        $deadlineDays = (int) Setting::get('cancellation_deadline_days', '2');
        $deadline = $booking->start_date->copy()->subDays($deadlineDays)->startOfDay();
        if (now()->startOfDay()->gt($deadline)) {
            return back()->with('error', 'Batas pengajuan pembatalan (H-'.$deadlineDays.' sebelum tanggal sewa) sudah terlewat.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $booking->cancellationRequests()->create([
            'user_id' => $request->user()->id,
            'reason' => $validated['reason'],
            'status' => CancellationStatus::Pending,
        ]);

        Activity::log('cancellation.request', 'Booking', $booking->id, ['code' => $booking->code]);

        return back()->with('success', 'Pengajuan pembatalan dikirim. Menunggu keputusan staff.');
    }

    private function ownedBooking(Request $request): Builder
    {
        return Booking::query()->where('user_id', $request->user()->id);
    }
}
