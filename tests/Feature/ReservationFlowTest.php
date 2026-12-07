<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\actingAs;

function newActiveUser(array $attributes = [])
{
    return User::query()->create(array_replace([
        'name' => 'Peminjam '.uniqid(),
        'email' => uniqid().'@demo.test',
        'password' => 'password',
        'phone' => '081234567890',
        'role' => 'user',
        'is_active' => true,
        'email_verified_at' => now(),
    ], $attributes));
}

function catalogEquipment(int $stock = 2): Equipment
{
    $category = Category::query()->create(['name' => 'Kategori '.uniqid()]);

    return Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat '.uniqid(),
        'total_stock' => $stock,
        'daily_rate' => 10000,
        'deposit_amount' => 5000,
        'replacement_cost' => 100000,
        'is_active' => true,
    ]);
}

function samplePackage(int $dailyRate = 90000): array
{
    $category = Category::query()->create(['name' => 'Paket '.uniqid()]);

    $make = fn (string $name, int $rate, int $deposit) => Equipment::query()->create([
        'category_id' => $category->id,
        'name' => $name.' '.uniqid(),
        'total_stock' => 5,
        'daily_rate' => $rate,
        'deposit_amount' => $deposit,
        'replacement_cost' => 500000,
        'is_active' => true,
    ]);

    $first = $make('Alat A', 60000, 40000);
    $second = $make('Alat B', 40000, 20000);

    $package = Package::query()->create([
        'name' => 'Paket Uji '.uniqid(),
        'description' => 'Paket testing.',
        'daily_rate' => $dailyRate,
    ]);
    $package->items()->create(['equipment_id' => $first->id, 'qty' => 1]);
    $package->items()->create(['equipment_id' => $second->id, 'qty' => 1]);

    return [$package, $first, $second];
}

uses(RefreshDatabase::class);

test('booking can be created and computed correctly', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(5);

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-07', // 3 hari
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
    ], [['equipment_id' => $equipment->id, 'qty' => 2]]);

    expect($booking->status)->toBe(BookingStatus::Pending)
        ->and($booking->payment_status)->toBe(PaymentStatus::Unpaid)
        ->and($booking->total_price)->toBe(3 * 10000 * 2) // 60000
        ->and($booking->deposit_total)->toBe(2 * 5000) // 10000
        ->and($booking->items()->count())->toBe(1);
});

test('availability is rechecked inside transaction to prevent overbooking', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(2);

    /** @var BookingService $service */
    $service = app(BookingService::class);

    $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06',
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ], [['equipment_id' => $equipment->id, 'qty' => 2]]);

    expect(fn () => $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06',
        'contact_name' => 'B',
        'contact_email' => 'b@demo.test',
        'contact_phone' => '081000000002',
    ], [['equipment_id' => $equipment->id, 'qty' => 1]]))->toThrow(ValidationException::class);
});

test('sandbox payment confirms booking and records payment', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(3);

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06',
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ], [['equipment_id' => $equipment->id, 'qty' => 1]]);

    $result = $service->payWithSandbox($booking, $booking->total_price);

    expect($result->status)->toBe(BookingStatus::Confirmed)
        ->and($result->payment_status)->toBe(PaymentStatus::Paid)
        ->and($result->payments()->count())->toBe(1)
        ->and($result->payments()->first()->amount)->toBe(20000);
});

test('package booking splits into equipment items with package pricing', function () {
    $user = newActiveUser();
    $category = Category::query()->create(['name' => 'PaketK '.uniqid()]);
    $equipment = Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat Paket',
        'total_stock' => 10,
        'daily_rate' => 50000,
        'deposit_amount' => 40000,
        'replacement_cost' => 500000,
        'is_active' => true,
    ]);

    $package = Package::query()->create([
        'name' => 'Paket Uji',
        'description' => 'Paket testing.',
        'daily_rate' => 80000,
    ]);
    $package->items()->create(['equipment_id' => $equipment->id, 'qty' => 2]);

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06', // 2 hari
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ], [], $package);

    expect($booking->total_price)->toBe(2 * 80000) // paket daily_rate x 2 hari
        ->and($booking->deposit_total)->toBe(2 * 40000)
        ->and($booking->items()->first()->unit_price)->toBe(50000) // harga satuan alat, bukan tarif paket
        ->and($booking->items->sum(fn ($item) => $item->unit_price * $item->qty))->toBe(50000 * 2);
});

test('owner can open payment page while other users cannot', function () {
    $owner = newActiveUser();
    $other = newActiveUser();
    $equipment = catalogEquipment(3);

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($owner, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06',
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ], [['equipment_id' => $equipment->id, 'qty' => 1]]);

    actingAs($owner)->get(route('user.reservation.payment', ['booking' => $booking->code]))
        ->assertOk();

    actingAs($other)->get(route('user.reservation.payment', ['booking' => $booking->code]))
        ->assertNotFound();

    actingAs($other)->post(route('user.reservation.pay', ['booking' => $booking->code]))
        ->assertNotFound();
});

test('store rejects past dates and end before start', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(3);

    actingAs($user)->postJson(route('user.reservation.store'), [
        'mode' => 'items',
        'items' => [['equipment_id' => $equipment->id, 'qty' => 1]],
        'start_date' => '2026-01-01',
        'end_date' => '2026-11-06',
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ])->assertStatus(422);

    actingAs($user)->postJson(route('user.reservation.store'), [
        'mode' => 'items',
        'items' => [['equipment_id' => $equipment->id, 'qty' => 1]],
        'start_date' => '2026-11-10',
        'end_date' => '2026-11-05',
        'contact_name' => 'A',
        'contact_email' => 'a@demo.test',
        'contact_phone' => '081000000001',
    ])->assertStatus(422);
});

test('check endpoint returns quote for items mode and structured errors', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(5);

    actingAs($user)->postJson(route('user.reservation.check'), [
        'mode' => 'items',
        'items' => [['equipment_id' => $equipment->id, 'qty' => 2]],
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(3)->toDateString(),
    ])->assertOk()
        ->assertJsonStructure(['total_price', 'deposit_total', 'days']);

    actingAs($user)->postJson(route('user.reservation.check'), [
        'mode' => 'items',
        'items' => [['equipment_id' => $equipment->id, 'qty' => 1]],
        'start_date' => today()->addDays(3)->toDateString(),
        'end_date' => today()->addDay()->toDateString(),
    ])->assertStatus(422)->assertJsonStructure(['error']);

    actingAs($user)->postJson(route('user.reservation.check'), [
        'mode' => 'package',
        'package_id' => null,
        'items' => [],
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(2)->toDateString(),
    ])->assertStatus(422)->assertJsonStructure(['error']);
});

test('check endpoint prices a package once per day, not per item', function () {
    $user = newActiveUser();
    [$package] = samplePackage(90000);

    actingAs($user)->postJson(route('user.reservation.check'), [
        'mode' => 'package',
        'package_id' => $package->id,
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(3)->toDateString(), // 3 hari
    ])->assertOk()
        ->assertJsonPath('days', 3)
        ->assertJsonPath('total_price', 3 * 90000) // 270000, bukan 90000 x 2 item x 3 hari
        ->assertJsonPath('deposit_total', 40000 + 20000);
});

test('package reservation can be submitted without manual item lines', function () {
    $user = newActiveUser();
    [$package] = samplePackage(90000);

    actingAs($user)->postJson(route('user.reservation.store'), [
        'mode' => 'package',
        'package_id' => $package->id,
        'items' => [],
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(3)->toDateString(),
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
    ])->assertOk()
        ->assertJsonStructure(['redirect']);

    $booking = $user->bookings()->latest('id')->first();

    expect($booking)->not->toBeNull()
        ->and($booking->total_price)->toBe(3 * 90000)
        ->and($booking->deposit_total)->toBe(40000 + 20000);
});

test('payment page lists unit prices and the package saving', function () {
    $user = newActiveUser();
    [$package] = samplePackage(90000); // satuan 60000 + 40000 per hari → paket lebih murah

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($user, [
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(3)->toDateString(), // 3 hari
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
    ], [], $package);

    expect($booking->items->pluck('unit_price')->all())->toBe([60000, 40000]);

    actingAs($user)->get(route('user.reservation.payment', ['booking' => $booking->code]))
        ->assertOk()
        ->assertSee('Rp60,000')
        ->assertSee('Rp40,000')
        ->assertSee('Total harga satuan')
        ->assertSee('Hemat harga paket')
        ->assertSee('Rp270,000'); // total sewa paket 90000 x 3
});

test('items mode still requires at least one item', function () {
    $user = newActiveUser();

    actingAs($user)->postJson(route('user.reservation.store'), [
        'mode' => 'items',
        'items' => [],
        'start_date' => today()->addDay()->toDateString(),
        'end_date' => today()->addDays(2)->toDateString(),
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['items']);
});

test('booking detail url uses the booking code, not the numeric id', function () {
    $user = newActiveUser();
    $equipment = catalogEquipment(3);

    /** @var BookingService $service */
    $service = app(BookingService::class);
    $booking = $service->create($user, [
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-06',
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
    ], [['equipment_id' => $equipment->id, 'qty' => 1]]);

    expect(route('user.reservation.show', $booking))
        ->toEndWith('/user/reservasi/'.$booking->code);

    actingAs($user)->get('/user/reservasi/'.$booking->id)->assertNotFound();
});
