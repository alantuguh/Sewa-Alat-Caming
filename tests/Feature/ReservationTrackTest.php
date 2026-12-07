<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function trackUser(): User
{
    return User::factory()->create();
}

function trackBooking(User $user, array $overrides = []): Booking
{
    $category = Category::query()->create(['name' => 'Kategori '.uniqid()]);
    $equipment = Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat '.uniqid(),
        'total_stock' => 3,
        'daily_rate' => 20000,
        'deposit_amount' => 10000,
        'replacement_cost' => 200000,
        'is_active' => true,
    ]);

    $booking = Booking::query()->create(array_merge([
        'code' => 'TK-'.strtoupper(substr(uniqid(), -6)),
        'user_id' => $user->id,
        'start_date' => now()->addDays(3)->toDateString(),
        'end_date' => now()->addDays(5)->toDateString(),
        'status' => BookingStatus::Confirmed,
        'total_price' => 60000,
        'deposit_total' => 10000,
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '081234567890',
        'payment_status' => PaymentStatus::Paid,
    ], $overrides));

    $booking->items()->create([
        'equipment_id' => $equipment->id,
        'qty' => 1,
        'unit_price' => 20000,
    ]);

    return $booking->fresh();
}

test('guest can open check reservation page', function () {
    $this->get('/cek-reservasi')->assertOk();
});

test('guest can look up booking by code', function () {
    $booking = trackBooking(trackUser());

    $this->post('/cek-reservasi', ['code' => $booking->code])
        ->assertOk()
        ->assertSee($booking->code)
        ->assertSee('Siap diambil');
});

test('lookup is case insensitive and trims input', function () {
    $booking = trackBooking(trackUser());

    $this->post('/cek-reservasi', ['code' => '  '.strtolower($booking->code).'  '])
        ->assertOk()
        ->assertSee($booking->code);
});

test('unknown code shows friendly not found', function () {
    $this->post('/cek-reservasi', ['code' => 'TK-NOTEXIST'])
        ->assertOk()
        ->assertSee('Kode tidak ditemukan');
});

test('check reservation endpoint is throttled', function () {
    foreach (range(1, 20) as $i) {
        $this->post('/cek-reservasi', ['code' => 'TK-X'.$i])->assertOk();
    }

    $this->post('/cek-reservasi', ['code' => 'TK-TOOMANY'])->assertStatus(429);
});

test('guest is redirected from riwayat', function () {
    $this->get('/user/riwayat')->assertRedirect('/login');
});

test('user riwayat only shows own bookings', function () {
    $me = trackUser();
    $other = trackUser();
    $mine = trackBooking($me, ['code' => 'TK-MINE1']);
    trackBooking($other, ['code' => 'TK-OTHER']);

    actingAs($me)
        ->get('/user/riwayat')
        ->assertOk()
        ->assertSee('TK-MINE1')
        ->assertDontSee('TK-OTHER');
});

test('riwayat can filter by status', function () {
    $me = trackUser();
    trackBooking($me, ['code' => 'TK-CONF1', 'status' => BookingStatus::Confirmed]);
    trackBooking($me, ['code' => 'TK-CANC1', 'status' => BookingStatus::Cancelled]);

    actingAs($me)->get('/user/riwayat?status=cancelled')
        ->assertOk()
        ->assertSee('TK-CANC1')
        ->assertDontSee('TK-CONF1');
});

test('owner can open booking detail with pickup card and qr', function () {
    $me = trackUser();
    $booking = trackBooking($me, ['code' => 'TK-CARD1']);

    actingAs($me)
        ->get('/user/reservasi/TK-CARD1')
        ->assertOk()
        ->assertSee('Kartu Pengambilan')
        ->assertSee('TK-CARD1');
});

test('pickup card only visible for confirmed or completed bookings', function () {
    $me = trackUser();
    trackBooking($me, ['code' => 'TK-PEND1', 'status' => BookingStatus::Pending, 'payment_status' => PaymentStatus::Unpaid]);

    actingAs($me)
        ->get('/user/reservasi/TK-PEND1')
        ->assertOk()
        ->assertDontSee('Kartu Pengambilan');
});

test('other users cannot open someone elses booking detail', function () {
    $owner = trackUser();
    trackBooking($owner, ['code' => 'TK-PRIV1']);
    $intruder = trackUser();

    actingAs($intruder)
        ->get('/user/reservasi/TK-PRIV1')
        ->assertNotFound();
});

test('guest cannot open booking detail', function () {
    $owner = trackUser();
    trackBooking($owner, ['code' => 'TK-GUEST']);

    $this->get('/user/reservasi/TK-GUEST')->assertRedirect('/login');
});

test('staff can filter reservation list by status', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    trackBooking(trackUser(), ['code' => 'TK-STAFF1', 'status' => BookingStatus::Confirmed]);
    trackBooking(trackUser(), ['code' => 'TK-STAFF2', 'status' => BookingStatus::Pending, 'payment_status' => PaymentStatus::Unpaid]);

    actingAs($staff)
        ->get('/staff/reservasi?status=pending')
        ->assertOk()
        ->assertSee('TK-STAFF2')
        ->assertDontSee('TK-STAFF1');
});
