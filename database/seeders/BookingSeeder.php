<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\CancellationStatus;
use App\Enums\EquipmentCondition;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CancellationRequest;
use App\Models\ConditionReport;
use App\Models\Equipment;
use App\Models\HandoverChecklist;
use App\Models\Payment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->where('role', Role::User)->where('is_active', true)->get();
        $staff = User::query()->where('role', Role::Staff)->first();
        $equipment = Equipment::query()->where('is_active', true)->orderBy('id')->get()->values();

        $today = CarbonImmutable::today();
        $serial = 0;

        // spec array: [userIndex, startOffsetDays, endOffsetDays, status, items[[equipmentId, qty]], cancelRequestStatus|null]
        $specs = [
            // Selesai (masa lalu)
            [0, -21, -18, BookingStatus::Completed, 'paid', [[1, 1], [5, 2], [6, 2], [9, 1]], null],
            [1, -20, -17, BookingStatus::Completed, 'paid', [[2, 2], [5, 4], [6, 4]], null],
            [2, -17, -14, BookingStatus::Completed, 'paid', [[1, 1], [7, 1], [8, 4], [9, 2]], null],
            [3, -15, -12, BookingStatus::Completed, 'paid', [[3, 1], [5, 6], [6, 6]], null],
            [0, -12, -9, BookingStatus::Completed, 'paid', [[2, 1], [5, 2], [10, 1]], null],
            [1, -11, -8, BookingStatus::Completed, 'paid', [[1, 1], [6, 3], [8, 2]], EquipmentCondition::Damaged->value],
            [2, -10, -7, BookingStatus::Completed, 'paid', [[12, 1], [13, 1], [9, 2]], null],
            [3, -7, -4, BookingStatus::Completed, 'paid', [[2, 2], [5, 4]], null],
            // Dikonfirmasi (mendatang)
            [0, 2, 5, BookingStatus::Confirmed, 'paid', [[1, 1], [5, 3], [6, 3]], null],
            [1, 3, 6, BookingStatus::Confirmed, 'paid', [[4, 1], [8, 2]], null],
            [2, 5, 8, BookingStatus::Confirmed, 'paid', [[11, 2], [10, 1]], null],
            [3, 6, 9, BookingStatus::Confirmed, 'paid', [[1, 1], [7, 1], [8, 4], [9, 2]], null],
            [0, 8, 11, BookingStatus::Confirmed, 'paid', [[3, 1], [5, 4], [6, 4]], null],
            [1, 9, 12, BookingStatus::Confirmed, 'paid', [[2, 1], [13, 1]], null],
        ];

        $cancellationSpecs = [
            // status cancelled: [2, approved], [3, rejected]; pending booking with pending request [0]
        ];

        foreach ($specs as $spec) {
            [$userIndex, $startOffset, $endOffset, $status, $paymentStatus, $items, $damagedEquipmentId] = $spec;

            $user = $users[$userIndex];
            $start = $today->addDays($startOffset);
            $end = $today->addDays($endOffset);

            $booking = $this->createBooking($user, $start, $end, $status, PaymentStatus::from($paymentStatus), $items, $equipment, $serial++, $damagedEquipmentId);
        }

        // Booking dibatalkan + pengajuan pembatalan
        $cancelledSpecs = [
            [0, 10, 13, CancellationStatus::Approved, 'unpaid'],
            [1, 12, 15, CancellationStatus::Rejected, 'paid'],
            [2, 14, 17, CancellationStatus::Approved, 'refunded'],
        ];
        foreach ($cancelledSpecs as $spec) {
            [$userIndex, $startOffset, $endOffset, $cancelStatus, $paymentStatus] = $spec;
            $user = $users[$userIndex];
            $start = $today->addDays($startOffset);
            $end = $today->addDays($endOffset);

            $booking = $this->createBooking($user, $start, $end, BookingStatus::Cancelled, PaymentStatus::from($paymentStatus), [[2, 1], [5, 2]], $equipment, $serial++);

            CancellationRequest::query()->create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'reason' => $cancelStatus === CancellationStatus::Rejected
                    ? 'Berangkat kerja mendadak, tanggalnya kemungkinan diubah.'
                    : 'Interferensi kondisi cuaca, mengurungkan rencana camping.',
                'status' => $cancelStatus,
                'handled_by' => $cancelStatus === CancellationStatus::Pending ? null : $staff->id,
                'handled_note' => $cancelStatus === CancellationStatus::Rejected
                    ? 'Batas pembatalan dua hari terlewat, pengajuan tidak dapat diproses.'
                    : ($cancelStatus === CancellationStatus::Approved ? 'Memenuhi batas pembatalan, disetujui.' : null),
                'refund_note' => $cancelStatus === CancellationStatus::Approved
                    ? 'Refund dikirim sesuai persentase pengaturan sistem.'
                    : null,
                'refund_amount' => $cancelStatus === CancellationStatus::Approved
                    ? (int) ($booking->total_price * 0.7)
                    : 0,
                'handled_at' => $cancelStatus === CancellationStatus::Pending ? null : now()->subDays(1),
            ]);
        }

        // Booking pending + pengajuan pembatalan menunggu keputusan
        $user = $users[3];
        $booking = $this->createBooking($user, $today->addDays(15), $today->addDays(18), BookingStatus::Pending, PaymentStatus::Unpaid, [[1, 1], [9, 1]], $equipment, $serial++);
        CancellationRequest::query()->create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'reason' => 'Jadwal berubah, mohon dibatalkan.',
            'status' => CancellationStatus::Pending,
        ]);

        // Booking pending lain supaya antrean staff tidak kosong
        $this->createBooking($users[0], $today->addDays(20), $today->addDays(23), BookingStatus::Pending, PaymentStatus::Unpaid, [[12, 1], [13, 1]], $equipment, $serial++);
        $this->createBooking($users[1], $today->addDays(18), $today->addDays(21), BookingStatus::Pending, PaymentStatus::Unpaid, [[2, 2], [5, 4], [6, 4]], $equipment, $serial++);

        $this->seedActivityLogs($staff);
    }

    private function createBooking(User $user, CarbonImmutable $start, CarbonImmutable $end, BookingStatus $status, PaymentStatus $paymentStatus, array $items, $equipment, int $serial, ?string $damagedEquipmentId = null): Booking
    {
        $days = (int) $start->diffInDays($end) + 1;

        $totalPrice = 0;
        $depositTotal = 0;
        foreach ($items as [$equipmentId, $qty]) {
            $item = $equipment[$equipmentId - 1];
            $totalPrice += $item->daily_rate * $days * $qty;
            $depositTotal += $item->deposit_amount * $qty;
        }

        $booking = Booking::query()->create([
            'code' => 'TK-'.strtoupper(Str::padLeft(base_convert((string) random_int(0, 1679615), 10, 36), 6, '0')),
            'user_id' => $user->id,
            'start_date' => $start,
            'end_date' => $end,
            'status' => $status,
            'total_price' => $totalPrice,
            'deposit_total' => $depositTotal,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone ?? '0812-0000-0000',
            'payment_status' => $paymentStatus,
        ]);

        foreach ($items as [$equipmentId, $qty]) {
            $item = $equipment[$equipmentId - 1];
            $booking->items()->create([
                'equipment_id' => $item->id,
                'qty' => $qty,
                'unit_price' => $item->daily_rate,
            ]);
        }

        if ($paymentStatus === PaymentStatus::Paid) {
            Payment::query()->create([
                'booking_id' => $booking->id,
                'method' => PaymentMethod::Sandbox,
                'amount' => $totalPrice,
                'status' => PaymentTransactionStatus::Success,
                'provider_ref' => 'SBX-'.strtoupper(Str::random(10)),
            ]);
        }

        if ($status === BookingStatus::Completed || $status === BookingStatus::Confirmed) {
            $labels = [];
            foreach ($booking->items()->with('equipment')->get() as $item) {
                $labels[] = $item->qty.'x '.$item->equipment->name.' — kondisi baik saat serah terima';
            }
            HandoverChecklist::query()->create([
                'booking_id' => $booking->id,
                'items' => json_encode($labels),
                'checked_at' => $status === BookingStatus::Completed ? $start->copy()->addHours(9) : null,
            ]);
        }

        if ($status === BookingStatus::Completed) {
            $reporterId = User::query()->where('role', Role::Staff)->value('id');
            $hasDamage = $damagedEquipmentId !== null;
            $firstItem = true;
            foreach ($booking->items()->with('equipment')->get() as $item) {
                $isDamaged = $hasDamage && $firstItem;
                ConditionReport::query()->create([
                    'booking_id' => $booking->id,
                    'equipment_id' => $item->equipment_id,
                    'equipment_condition' => $isDamaged ? EquipmentCondition::Damaged : EquipmentCondition::Good,
                    'qty' => $item->qty,
                    'note' => $isDamaged ? 'Batang tenda patah satu.' : null,
                    'replacement_fee' => $isDamaged ? $item->equipment->replacement_cost : 0,
                    'reported_by' => $reporterId,
                ]);
                $firstItem = false;
            }
        }

        return $booking;
    }

    private function seedActivityLogs($staff): void
    {
        $recentBookings = Booking::query()->latest('id')->take(6)->get();

        foreach ($recentBookings as $booking) {
            ActivityLog::query()->create([
                'actor_id' => $staff->id,
                'actor_role' => Role::Staff->value,
                'action' => 'booking.confirm',
                'entity' => 'booking',
                'entity_id' => $booking->id,
                'detail' => json_encode(['code' => $booking->code]),
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subMinutes(random_int(30, 720)),
            ]);
        }
    }
}
