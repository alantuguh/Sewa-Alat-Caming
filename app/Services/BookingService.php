<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\User;
use App\Models\Voucher;
use App\Notifications\BookingStatusChanged;
use App\Notifications\StaffBookingAlert;
use App\Support\Activity;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly PricingService $pricing,
    ) {}

    /**
     * Membuat booking beserta item alat di dalam transaksi, dengan kunci baris
     * equipment (lockForUpdate) dan pengecekan ulang stok untuk mencegah overbooking.
     *
     * @param  array{start_date: string, end_date: string, contact_name: string, contact_email: string, contact_phone: string}  $data
     * @param  array<int, array{equipment_id: int, qty: int}>  $lines
     * @param  Package|null  $package  Jika diisi, harga memakai tarif paket dan item dipecah dari isi paket.
     */
    public function create(User $user, array $data, array $lines, ?Package $package = null): Booking
    {
        $booking = DB::transaction(function () use ($user, $data, $lines, $package) {
            if ($package && $package->items()->exists()) {
                $lines = $package->items()
                    ->with('equipment')
                    ->get()
                    ->map(fn ($item) => ['equipment_id' => $item->equipment_id, 'qty' => (int) $item->qty])
                    ->all();
            }

            $equipmentIds = collect($lines)->pluck('equipment_id')->unique()->values();

            $equipment = Equipment::query()
                ->whereIn('id', $equipmentIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($equipmentIds as $id) {
                if (! $equipment->has($id)) {
                    throw ValidationException::withMessages(['items' => 'Ada alat yang tidak ditemukan.']);
                }
                if (! $equipment[$id]->is_active) {
                    throw ValidationException::withMessages(['items' => 'Ada alat yang sedang tidak tersedia.']);
                }
            }

            $start = Carbon::parse($data['start_date']);
            $end = Carbon::parse($data['end_date']);

            $startString = $start->toDateString();
            $endString = $end->toDateString();

            foreach ($lines as $line) {
                $item = $equipment[$line['equipment_id']];
                $requested = (int) $line['qty'];
                $available = $this->availability->available($item, $startString, $endString);

                if ($requested > $available) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$item->name} tersedia {$available} unit pada tanggal tersebut.",
                    ]);
                }
            }

            $quoteLines = collect($lines)->map(function (array $line) use ($equipment, $package) {
                $item = $equipment[$line['equipment_id']];

                return [
                    'daily_rate' => $package ? 0 : $item->daily_rate,
                    'deposit_amount' => $item->deposit_amount,
                    'qty' => (int) $line['qty'],
                ];
            })->all();

            if ($package) {
                // Tarif paket dihitung sekali per hari, bukan per unit alat.
                $quoteLines[] = [
                    'daily_rate' => $package->daily_rate,
                    'deposit_amount' => 0,
                    'qty' => 1,
                ];
            }

            $quote = $this->pricing->quote($quoteLines, $start, $end);

            $booking = Booking::query()->create([
                'code' => $this->generateCode(),
                'user_id' => $user->id,
                'start_date' => $startString,
                'end_date' => $endString,
                'status' => BookingStatus::Pending,
                'total_price' => $quote['total_price'],
                'deposit_total' => $quote['deposit_total'],
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'payment_status' => PaymentStatus::Unpaid,
            ]);

            foreach ($lines as $line) {
                BookingItem::query()->create([
                    'booking_id' => $booking->id,
                    'equipment_id' => $line['equipment_id'],
                    'qty' => (int) $line['qty'],
                    // Simpan harga satuan alat, bukan tarif paket — total tetap dihitung dari tarif paket.
                    'unit_price' => $equipment[$line['equipment_id']]->daily_rate,
                ]);
            }

            return $booking;
        });

        Activity::log('booking.create', 'Booking', $booking->id, ['code' => $booking->code]);

        $this->notifyStaff(
            $booking,
            'booking.created',
            'Reservasi baru '.$booking->code.' dari '.$booking->contact_name.' menunggu pembayaran/konfirmasi.'
        );

        return $booking;
    }

    private function generateCode(): string
    {
        do {
            $code = 'TK-'.strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
        } while (Booking::query()->where('code', $code)->exists());

        return $code;
    }

    public function applyVoucher(Booking $booking, string $code): void
    {
        $voucher = Voucher::query()->where('code', strtoupper(trim($code)))->first();

        if (! $voucher || ! $voucher->isValidFor((int) $booking->total_price)) {
            throw ValidationException::withMessages(['voucher' => 'Kode voucher tidak valid atau sudah kedaluwarsa.']);
        }

        $discount = $voucher->discountFor((int) $booking->total_price);

        DB::transaction(function () use ($booking, $voucher, $discount) {
            $locked = Voucher::query()->whereKey($voucher->id)->lockForUpdate()->first();

            if (! $locked->isValidFor((int) $booking->total_price)) {
                throw ValidationException::withMessages(['voucher' => 'Kode voucher tidak valid atau sudah kedaluwarsa.']);
            }

            $locked->increment('used_count');

            $booking->update([
                'voucher_id' => $locked->id,
                'discount_amount' => $discount,
            ]);
        });

        Activity::log('booking.voucher', 'Booking', $booking->id, [
            'code' => $booking->code,
            'voucher' => $voucher->code,
            'discount' => $discount,
        ]);
    }

    public function removeVoucher(Booking $booking): void
    {
        if (! $booking->voucher_id) {
            return;
        }

        DB::transaction(function () use ($booking) {
            Voucher::query()->whereKey($booking->voucher_id)->lockForUpdate()->first()?->decrement('used_count');
            $booking->update(['voucher_id' => null, 'discount_amount' => 0]);
        });
    }

    /**
     * Pembayaran sandbox: langsung lunas + booking dikonfirmasi.
     */
    public function payWithSandbox(Booking $booking, int $amount, string $method = 'sandbox'): Booking
    {
        $current = DB::transaction(function () use ($booking, $amount, $method) {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->first();

            if ($locked->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Booking ini tidak dapat dibayar.']);
            }

            $locked->update([
                'status' => BookingStatus::Confirmed,
                'payment_status' => PaymentStatus::Paid,
            ]);

            $locked->payments()->create([
                'method' => $method,
                'amount' => $amount,
                'status' => PaymentTransactionStatus::Success,
                'provider_ref' => 'SBX-'.strtoupper(uniqid()),
                'confirmed_at' => now(),
            ]);

            return $locked->refresh();
        });

        Activity::log('payment.sandbox', 'Booking', $current->id, ['code' => $current->code, 'amount' => $amount]);

        $current->user->notify(new BookingStatusChanged(
            $current,
            'payment.paid',
            'Pembayaran sandbox untuk booking '.$current->code.' berhasil. Reservasi Anda sudah dikonfirmasi.',
        ));

        $this->notifyStaff(
            $current,
            'payment.paid',
            'Pembayaran lunas (sandbox) untuk booking '.$current->code.'.',
        );

        return $current;
    }

    /**
     * Ajukan pembayaran transfer: upload bukti, menunggu verifikasi staff.
     */
    public function submitTransfer(Booking $booking, string $proofPath, int $amount, ?string $notes = null): Payment
    {
        $payment = DB::transaction(function () use ($booking, $proofPath, $amount, $notes) {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->first();

            if ($locked->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Booking ini tidak dapat dibayar.']);
            }

            $locked->payments()->where('status', PaymentTransactionStatus::Pending)->delete();

            return $locked->payments()->create([
                'method' => PaymentMethod::Transfer,
                'amount' => $amount,
                'status' => PaymentTransactionStatus::Pending,
                'provider_ref' => 'TRF-'.strtoupper(uniqid()),
                'proof_path' => $proofPath,
                'notes' => $notes,
            ]);
        });

        Activity::log('payment.transfer.submit', 'Booking', $booking->id, [
            'code' => $booking->code,
            'amount' => $amount,
        ]);

        $booking->user->notify(new BookingStatusChanged(
            $booking,
            'payment.submitted',
            'Bukti transfer untuk booking '.$booking->code.' sudah diterima. Menunggu verifikasi staff.',
        ));

        $this->notifyStaff(
            $booking,
            'payment.transfer.submitted',
            'Ada bukti transfer baru untuk booking '.$booking->code.' yang perlu diverifikasi.',
        );

        return $payment;
    }

    /**
     * Ajukan pembayaran tunai: dicatat, dikonfirmasi staff saat uang diterima.
     */
    public function submitCash(Booking $booking, int $amount): Payment
    {
        $payment = DB::transaction(function () use ($booking, $amount) {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->first();

            if ($locked->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Booking ini tidak dapat dibayar.']);
            }

            $locked->payments()->where('status', PaymentTransactionStatus::Pending)->delete();

            return $locked->payments()->create([
                'method' => PaymentMethod::Cash,
                'amount' => $amount,
                'status' => PaymentTransactionStatus::Pending,
                'provider_ref' => 'CSH-'.strtoupper(uniqid()),
                'notes' => 'Pembayaran tunai di tempat, menunggu konfirmasi staff.',
            ]);
        });

        Activity::log('payment.cash.submit', 'Booking', $booking->id, [
            'code' => $booking->code,
            'amount' => $amount,
        ]);

        $booking->user->notify(new BookingStatusChanged(
            $booking,
            'payment.submitted',
            'Pembayaran tunai untuk booking '.$booking->code.' tercatat. Menunggu konfirmasi staff.',
        ));

        $this->notifyStaff(
            $booking,
            'payment.cash.submitted',
            'Booking '.$booking->code.' memilih bayar tunai — konfirmasi saat uang diterima.',
        );

        return $payment;
    }

    /**
     * Staff menyetujui pembayaran transfer/tunai → lunas + booking dikonfirmasi.
     */
    public function confirmPayment(\App\Models\Payment $payment, User $staff, ?string $notes = null): Booking
    {
        $booking = DB::transaction(function () use ($payment, $staff, $notes) {
            $lockedBooking = Booking::query()->whereKey($payment->booking_id)->lockForUpdate()->first();
            $lockedPayment = \App\Models\Payment::query()->whereKey($payment->id)->lockForUpdate()->first();

            if ($lockedPayment->status !== PaymentTransactionStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses.']);
            }

            if ($lockedBooking->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Booking ini tidak dapat dikonfirmasi.']);
            }

            $lockedPayment->update([
                'status' => PaymentTransactionStatus::Success,
                'confirmed_by' => $staff->id,
                'confirmed_at' => now(),
                'notes' => $notes ?? $lockedPayment->notes,
            ]);

            $lockedBooking->update([
                'status' => BookingStatus::Confirmed,
                'payment_status' => PaymentStatus::Paid,
            ]);

            return $lockedBooking->refresh();
        });

        Activity::log('payment.confirm', 'Booking', $booking->id, [
            'code' => $booking->code,
            'payment_id' => $payment->id,
            'by' => $staff->name,
        ]);

        $booking->user->notify(new BookingStatusChanged(
            $booking,
            'payment.confirmed',
            'Pembayaran booking '.$booking->code.' sudah diverifikasi. Reservasi dikonfirmasi!',
        ));

        $this->notifyStaff(
            $booking,
            'payment.confirmed',
            'Pembayaran booking '.$booking->code.' dikonfirmasi oleh '.$staff->name.'.',
        );

        return $booking;
    }

    /**
     * Staff menolak pembayaran → pembayaran gagal, user bisa bayar ulang.
     */
    public function rejectPayment(\App\Models\Payment $payment, User $staff, string $reason): void
    {
        DB::transaction(function () use ($payment, $staff, $reason) {
            $locked = \App\Models\Payment::query()->whereKey($payment->id)->lockForUpdate()->first();

            if ($locked->status !== PaymentTransactionStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses.']);
            }

            if ($locked->proof_path && ! str_starts_with($locked->proof_path, 'data:')) {
                Storage::disk('public')->delete($locked->proof_path);
            }

            $locked->update([
                'status' => PaymentTransactionStatus::Failed,
                'confirmed_by' => $staff->id,
                'confirmed_at' => now(),
                'notes' => $reason,
                'proof_path' => null,
            ]);
        });

        $booking = $payment->booking;

        Activity::log('payment.reject', 'Booking', $booking->id, [
            'code' => $booking->code,
            'payment_id' => $payment->id,
            'reason' => $reason,
        ]);

        $booking->user->notify(new BookingStatusChanged(
            $booking,
            'payment.rejected',
            'Pembayaran booking '.$booking->code.' ditolak: '.$reason.' Silakan bayar ulang.',
        ));
    }

    public function notifyStaff(Booking $booking, string $event, string $message): void
    {
        User::query()
            ->whereIn('role', [Role::Staff->value, Role::Admin->value])
            ->where('is_active', true)
            ->get()
            ->each(fn (User $member) => $member->notify(new StaffBookingAlert($booking, $event, $message)));
    }
}
