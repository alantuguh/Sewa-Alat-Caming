<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('staff dashboard shows operational stats and booking chart', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    $owner = User::factory()->role(Role::User)->create();

    Booking::query()->create([
        'code' => 'TK-SDASH',
        'user_id' => $owner->id,
        'start_date' => now()->addDays(3)->toDateString(),
        'end_date' => now()->addDays(5)->toDateString(),
        'status' => BookingStatus::Pending,
        'total_price' => 100000,
        'deposit_total' => 20000,
        'contact_name' => $owner->name,
        'contact_email' => $owner->email,
        'contact_phone' => '0812-0000-0000',
        'payment_status' => PaymentStatus::Unpaid,
    ]);

    $this->actingAs($staff)
        ->get('/staff')
        ->assertOk()
        ->assertSee('Operasional hari ini')
        ->assertSee('Mulai Hari Ini')
        ->assertSee('Menunggu Konfirmasi')
        ->assertSee('TK-SDASH')
        ->assertSee('data-chart');
});

test('admin dashboard shows revenue stats and income chart', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    $owner = User::factory()->role(Role::User)->create();
    $booking = Booking::query()->create([
        'code' => 'TK-ADASH',
        'user_id' => $owner->id,
        'start_date' => now()->toDateString(),
        'end_date' => now()->addDays(2)->toDateString(),
        'status' => BookingStatus::Confirmed,
        'total_price' => 250000,
        'deposit_total' => 50000,
        'contact_name' => $owner->name,
        'contact_email' => $owner->email,
        'contact_phone' => '0812-0000-0000',
        'payment_status' => PaymentStatus::Paid,
    ]);

    Payment::query()->create([
        'booking_id' => $booking->id,
        'method' => PaymentMethod::Sandbox,
        'amount' => 250000,
        'status' => PaymentTransactionStatus::Success,
        'provider_ref' => 'SBX-DASH01',
    ]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Manajemen basecamp')
        ->assertSee('Total Pengguna')
        ->assertSee('Pendapatan')
        ->assertSee('250,000')
        ->assertSee('data-chart');
});

test('admin can open system dashboard with stats, role chart, and recent logs', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    $owner = User::factory()->role(Role::User)->create();
    $booking = Booking::query()->create([
        'code' => 'TK-SDASH2',
        'user_id' => $owner->id,
        'start_date' => now()->toDateString(),
        'end_date' => now()->addDays(1)->toDateString(),
        'status' => BookingStatus::Pending,
        'total_price' => 50000,
        'deposit_total' => 10000,
        'contact_name' => $owner->name,
        'contact_email' => $owner->email,
        'contact_phone' => '0812-0000-0000',
        'payment_status' => PaymentStatus::Unpaid,
    ]);

    Activity::log('booking.confirm', 'Booking', $booking->id, ['code' => $booking->code]);

    $this->actingAs($admin)
        ->get('/admin/sistem')
        ->assertOk()
        ->assertSee('Kontrol puncak sistem')
        ->assertSee('Total Akun')
        ->assertSee('Akun per Role')
        ->assertSee('Log Aktivitas')
        ->assertSee('data-chart');
});

test('staff cannot open system dashboard', function () {
    $staff = User::factory()->role(Role::Staff)->create();

    $this->actingAs($staff)->get('/admin/sistem')->assertForbidden();
});

test('user dashboard greets and links to reservation features', function () {
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)
        ->get('/user/dashboard')
        ->assertOk()
        ->assertSee('Basecamp pribadi')
        ->assertSee('Riwayat Sewa')
        ->assertSee('Buat Reservasi');
});
