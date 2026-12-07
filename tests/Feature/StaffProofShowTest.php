<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PaymentTransactionStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function staffProofBooking(string $code, string $proofPath): Booking
{
    $owner = User::factory()->role(Role::User)->create();
    $category = Category::query()->create(['name' => 'Kategori '.uniqid()]);
    $equipment = Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat Uji '.uniqid(),
        'total_stock' => 3,
        'daily_rate' => 50000,
        'deposit_amount' => 40000,
        'replacement_cost' => 500000,
        'is_active' => true,
    ]);

    $booking = Booking::query()->create([
        'code' => $code,
        'user_id' => $owner->id,
        'start_date' => now()->addDays(3)->toDateString(),
        'end_date' => now()->addDays(5)->toDateString(),
        'status' => BookingStatus::Pending,
        'total_price' => 100000,
        'deposit_total' => 80000,
        'contact_name' => 'Penguji',
        'contact_email' => 'penguji@demo.test',
        'contact_phone' => '081000000000',
        'payment_status' => PaymentStatus::Unpaid,
    ]);
    $booking->items()->create([
        'equipment_id' => $equipment->id,
        'qty' => 1,
        'unit_price' => 50000,
        'subtotal' => 100000,
    ]);

    Payment::query()->create([
        'booking_id' => $booking->id,
        'method' => PaymentMethod::Transfer,
        'amount' => 80000,
        'status' => PaymentTransactionStatus::Pending,
        'proof_path' => $proofPath,
        'notes' => 'test',
    ]);

    return $booking;
}

test('staff can open booking detail with pending transfer payment proof', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    staffProofBooking('TK-PROOF1', 'data:image/png;base64,iVBORw0KGgo=');

    $this->actingAs($staff)
        ->get('/staff/reservasi/TK-PROOF1')
        ->assertOk();
});

test('staff can open booking detail with missing file proof path', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    staffProofBooking('TK-PROOF2', 'payments/proofs/missing-file.jpg');

    $this->actingAs($staff)
        ->get('/staff/reservasi/TK-PROOF2')
        ->assertOk();
});

test('staff can verify pending payment and booking becomes confirmed', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    $booking = staffProofBooking('TK-PROOF3', 'data:image/png;base64,iVBORw0KGgo=');
    $payment = $booking->payments()->firstOrFail();

    $this->actingAs($staff)
        ->from('/staff/reservasi/TK-PROOF3')
        ->post('/staff/pembayaran/'.$payment->id.'/verifikasi', ['notes' => 'OK'])
        ->assertRedirect('/staff/reservasi/TK-PROOF3')
        ->assertSessionHasNoErrors();

    $this->assertSame(PaymentTransactionStatus::Success, $payment->refresh()->status);
    $this->assertSame(BookingStatus::Confirmed, $booking->refresh()->status);
});
