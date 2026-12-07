<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function systemAdmin(): User
{
    return User::factory()->role(Role::Admin)->create();
}

test('admin can open settings page', function () {
    $this->actingAs(systemAdmin())
        ->get('/admin/pengaturan')
        ->assertOk()
        ->assertSee('Pengaturan Sistem')
        ->assertSee('Batas pembatalan');
});

test('admin can update system settings', function () {
    $admin = systemAdmin();

    $this->actingAs($admin)
        ->patch('/admin/pengaturan', [
            'business_name' => 'TendaKu Baru',
            'business_email' => 'baru@tendaku.test',
            'business_phone' => '0811-1111-2222',
            'business_address' => 'Jl. Gunung Baru No. 1',
            'operational_hours' => '09.00 - 18.00 WIB',
            'cancellation_deadline_days' => '3',
            'default_refund_percentage' => '50',
        ])
        ->assertRedirect(route('admin.settings.edit'))
        ->assertSessionHas('success');

    expect(Setting::get('business_name'))->toBe('TendaKu Baru');
    expect(Setting::get('cancellation_deadline_days'))->toBe('3');
    expect(Setting::get('default_refund_percentage'))->toBe('50');

    $this->assertDatabaseHas('activity_logs', [
        'actor_id' => $admin->id,
        'action' => 'settings.update',
    ]);
});

test('settings validation rejects invalid refund percentage', function () {
    $this->actingAs(systemAdmin())
        ->from('/admin/pengaturan')
        ->patch('/admin/pengaturan', [
            'business_name' => 'TendaKu',
            'business_email' => 'halo@tendaku.test',
            'business_phone' => '0812-0000-2026',
            'business_address' => 'Jl. Merapi No. 12',
            'operational_hours' => '08.00 - 20.00 WIB',
            'cancellation_deadline_days' => '2',
            'default_refund_percentage' => '150',
        ])
        ->assertSessionHasErrors('default_refund_percentage');
});

test('staff cannot access settings page', function () {
    $staff = User::factory()->role(Role::Staff)->create();

    $this->actingAs($staff)->get('/admin/pengaturan')->assertForbidden();
});

test('admin can open export page', function () {
    $this->actingAs(systemAdmin())
        ->get('/admin/ekspor')
        ->assertOk()
        ->assertSee('Unduh CSV')
        ->assertSee('Unduh CSV Reservasi');
});

test('booking csv export contains headers and booking rows', function () {
    $owner = User::factory()->role(Role::User)->create();
    Booking::query()->create([
        'code' => 'TK-EXP01',
        'user_id' => $owner->id,
        'start_date' => now()->addDays(5)->toDateString(),
        'end_date' => now()->addDays(7)->toDateString(),
        'status' => BookingStatus::Confirmed,
        'total_price' => 200000,
        'deposit_total' => 50000,
        'contact_name' => 'Peminjam Ekspor',
        'contact_email' => 'ekspor@demo.test',
        'contact_phone' => '0812-0000-0001',
        'payment_status' => PaymentStatus::Paid,
    ]);

    $response = $this->actingAs(systemAdmin())->get('/admin/ekspor/reservasi');

    $response->assertOk();
    expect($response->headers->get('Content-Disposition'))->toContain('.csv');

    $csv = $response->streamedContent();
    expect($csv)->toContain('Kode,Peminjam,Email');
    expect($csv)->toContain('TK-EXP01');
    expect($csv)->toContain('Peminjam Ekspor');
});

test('user csv export contains headers and user rows', function () {
    $user = User::factory()->role(Role::User)->create(['name' => 'Warga Ekspor']);

    $response = $this->actingAs(systemAdmin())->get('/admin/ekspor/pengguna');

    $response->assertOk();
    $csv = $response->streamedContent();
    expect($csv)->toContain('Nama,Email,Telepon');
    expect($csv)->toContain('Warga Ekspor');
});

test('export actions are recorded in activity log', function () {
    $admin = systemAdmin();

    $this->actingAs($admin)->get('/admin/ekspor/reservasi')->assertOk();
    $this->actingAs($admin)->get('/admin/ekspor/pengguna')->assertOk();

    $this->assertDatabaseHas('activity_logs', ['actor_id' => $admin->id, 'action' => 'export.bookings']);
    $this->assertDatabaseHas('activity_logs', ['actor_id' => $admin->id, 'action' => 'export.users']);
});

test('staff cannot export data', function () {
    $staff = User::factory()->role(Role::Staff)->create();

    $this->actingAs($staff)->get('/admin/ekspor/reservasi')->assertForbidden();
    $this->actingAs($staff)->get('/admin/ekspor/pengguna')->assertForbidden();
});

test('guest is redirected from settings and export', function () {
    $this->get('/admin/pengaturan')->assertRedirect('/login');
    $this->get('/admin/ekspor')->assertRedirect('/login');
});
