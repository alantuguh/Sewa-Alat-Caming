<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeEquipment(int $stock = 5): Equipment
{
    $category = Category::query()->create(['name' => 'Tenda']);

    return Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Tenda Test '.uniqid(),
        'total_stock' => $stock,
        'daily_rate' => 10000,
        'deposit_amount' => 5000,
        'replacement_cost' => 100000,
        'is_active' => true,
    ]);
}

function seedBooking(Equipment $equipment, string $start, string $end, BookingStatus $status, int $qty = 3): Booking
{
    $user = User::query()->create([
        'name' => 'Pemakai '.uniqid(),
        'email' => uniqid().'@demo.test',
        'password' => Hash::make('password'),
        'phone' => '081234567890',
        'role' => 'user',
        'is_active' => true,
        'email_verified_at' => now(),
    ]);

    $booking = Booking::query()->create([
        'code' => 'TK-'.strtoupper(uniqid()),
        'user_id' => $user->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => $status,
        'total_price' => 100000,
        'deposit_total' => 5000,
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => $user->phone,
    ]);

    BookingItem::query()->create([
        'booking_id' => $booking->id,
        'equipment_id' => $equipment->id,
        'qty' => $qty,
        'unit_price' => $equipment->daily_rate,
    ]);

    return $booking;
}

test('reserved qty only counts pending and confirmed bookings', function () {
    $equipment = makeEquipment(10);
    seedBooking($equipment, '2026-11-05', '2026-11-08', BookingStatus::Pending, 3);
    seedBooking($equipment, '2026-11-06', '2026-11-07', BookingStatus::Confirmed, 2);
    seedBooking($equipment, '2026-11-05', '2026-11-08', BookingStatus::Cancelled, 4); // tidak dihitung
    seedBooking($equipment, '2026-12-01', '2026-12-03', BookingStatus::Confirmed, 5); // tidak overlap

    $service = app(AvailabilityService::class);

    expect($service->reservedQty($equipment, '2026-11-05', '2026-11-08'))->toBe(5)
        ->and($service->available($equipment, '2026-11-05', '2026-11-08'))->toBe(5);
});

test('overlap boundaries are inclusive', function () {
    $equipment = makeEquipment(10);
    $service = app(AvailabilityService::class);
    seedBooking($equipment, '2026-11-10', '2026-11-12', BookingStatus::Confirmed, 2);

    // Tepat di tepi: 11-10..12 overlap penuh
    expect($service->reservedQty($equipment, '2026-11-10', '2026-11-12'))->toBe(2)
        // Mulai sebelum, berakhir di hari mulai
        ->and($service->reservedQty($equipment, '2026-11-09', '2026-11-10'))->toBe(2)
        // Mulai di hari selesai, berakhir setelahnya
        ->and($service->reservedQty($equipment, '2026-11-12', '2026-11-15'))->toBe(2)
        // Berakhir sebelum start & mulai setelah end: tidak overlap
        ->and($service->reservedQty($equipment, '2026-11-01', '2026-11-09'))->toBe(0)
        ->and($service->reservedQty($equipment, '2026-11-13', '2026-11-20'))->toBe(0);
});

test('available never negative', function () {
    $equipment = makeEquipment(3);
    seedBooking($equipment, '2026-11-05', '2026-11-06', BookingStatus::Confirmed, 5);

    $service = app(AvailabilityService::class);

    expect($service->available($equipment, '2026-11-05', '2026-11-06'))->toBe(0);
});

test('availableForMany aggregates multiple equipment in one map', function () {
    $a = makeEquipment(4);
    $b = makeEquipment(6);
    seedBooking($a, '2026-11-05', '2026-11-06', BookingStatus::Pending, 2);
    seedBooking($b, '2026-12-01', '2026-12-02', BookingStatus::Confirmed, 3);

    $service = app(AvailabilityService::class);
    $map = $service->availableForMany([$a, $b], '2026-11-05', '2026-11-06');

    expect($map[$a->id])->toBe(2)
        ->and($map[$b->id])->toBe(6);
});
