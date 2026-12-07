<?php

use App\Enums\BookingStatus;
use App\Enums\CancellationStatus;
use App\Enums\EquipmentCondition;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\CancellationRequest;
use App\Models\Category;
use App\Models\ConditionReport;
use App\Models\Equipment;
use App\Models\HandoverChecklist;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::set('default_refund_percentage', '70');
    Setting::set('cancellation_deadline_days', '2');
});

function cancelStaff(): User
{
    return User::factory()->role(Role::Staff)->create();
}

function cancelBooking(User $user, array $overrides = []): Booking
{
    $category = Category::query()->create(['name' => 'Kategori '.uniqid()]);
    $equipment = Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat '.uniqid(),
        'total_stock' => 5,
        'daily_rate' => 50000,
        'deposit_amount' => 20000,
        'replacement_cost' => 300000,
        'is_active' => true,
    ]);

    $booking = Booking::query()->create(array_merge([
        'code' => 'TK-CANCEL',
        'user_id' => $user->id,
        'start_date' => now()->addDays(7)->toDateString(),
        'end_date' => now()->addDays(9)->toDateString(),
        'status' => BookingStatus::Confirmed,
        'total_price' => 150000,
        'deposit_total' => 40000,
        'contact_name' => $user->name,
        'contact_email' => $user->email,
        'contact_phone' => '0812-0000-0000',
        'payment_status' => PaymentStatus::Unpaid,
    ], $overrides));

    $booking->items()->create([
        'equipment_id' => $equipment->id,
        'qty' => 2,
        'unit_price' => 50000,
    ]);

    return $booking;
}

test('user can request cancellation for confirmed booking', function () {
    $user = User::factory()->role(Role::User)->create();
    $booking = cancelBooking($user, ['code' => 'TK-REQ01']);

    $this->actingAs($user)
        ->post('/user/reservasi/TK-REQ01/batal', ['reason' => 'Jadwal berubah karena hujan lebat.'])
        ->assertRedirect()
        ->assertSessionHas('success');

    $cancellation = CancellationRequest::query()->where('booking_id', $booking->id)->first();
    expect($cancellation)->not->toBeNull();
    expect($cancellation->status)->toBe(CancellationStatus::Pending);
    expect($cancellation->reason)->toContain('hujan lebat');
});

test('cancellation request requires a meaningful reason', function () {
    $user = User::factory()->role(Role::User)->create();
    cancelBooking($user, ['code' => 'TK-REQ02']);

    $this->actingAs($user)
        ->from('/user/reservasi/TK-REQ02')
        ->post('/user/reservasi/TK-REQ02/batal', ['reason' => 'pendek'])
        ->assertSessionHasErrors('reason');
});

test('user cannot request cancellation twice while one is pending', function () {
    $user = User::factory()->role(Role::User)->create();
    $booking = cancelBooking($user, ['code' => 'TK-REQ03']);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Pengajuan pertama yang sudah menunggu.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($user)
        ->post('/user/reservasi/TK-REQ03/batal', ['reason' => 'Pengajuan kedua yang tidak boleh masuk.'])
        ->assertSessionHas('error');

    expect(CancellationRequest::query()->where('booking_id', $booking->id)->count())->toBe(1);
});

test('cancellation request is blocked after deadline', function () {
    $user = User::factory()->role(Role::User)->create();
    $booking = cancelBooking($user, ['code' => 'TK-REQ04', 'start_date' => now()->addDay()->toDateString(), 'end_date' => now()->addDays(3)->toDateString()]);

    $this->actingAs($user)
        ->post('/user/reservasi/TK-REQ04/batal', ['reason' => 'Terlalu dekat dengan tanggal sewa, harusnya ditolak.'])
        ->assertSessionHas('error');

    expect(CancellationRequest::query()->where('booking_id', $booking->id)->exists())->toBeFalse();
});

test('user cannot cancel someone elses booking', function () {
    $owner = User::factory()->role(Role::User)->create();
    $other = User::factory()->role(Role::User)->create();
    cancelBooking($owner, ['code' => 'TK-REQ05']);

    $this->actingAs($other)
        ->post('/user/reservasi/TK-REQ05/batal', ['reason' => 'Saya bukan pemilik reservasi ini.'])
        ->assertNotFound();
});

test('staff approving cancellation cancels booking and refunds paid booking', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-APR01', 'payment_status' => PaymentStatus::Paid, 'total_price' => 100000]);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Cuaca buruk, rencana camping dibatalkan.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-APR01/batal/setujui')
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe(BookingStatus::Cancelled);
    expect($booking->payment_status)->toBe(PaymentStatus::Refunded);

    $cancellation = $booking->cancellationRequest;
    expect($cancellation->status)->toBe(CancellationStatus::Approved);
    expect($cancellation->refund_amount)->toBe(70000);
    expect($cancellation->handled_by)->toBe($staff->id);
    expect($cancellation->handled_at)->not->toBeNull();
});

test('staff approving unpaid cancellation records zero refund', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-APR02', 'payment_status' => PaymentStatus::Unpaid]);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Berubah pikiran sebelum membayar.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-APR02/batal/setujui')
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe(BookingStatus::Cancelled);
    expect($booking->payment_status)->toBe(PaymentStatus::Unpaid);
    expect($booking->cancellationRequest->refund_amount)->toBe(0);
});

test('staff rejection keeps booking alive with note', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-REJ01']);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Mengajukan pembatalan mendadak.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($staff)
        ->from('/staff/reservasi/TK-REJ01')
        ->post('/staff/reservasi/TK-REJ01/batal/tolak', ['handled_note' => 'Batas pembatalan terlewat, pengajuan tidak dapat diproses.'])
        ->assertRedirect('/staff/reservasi/TK-REJ01');

    $booking->refresh();
    expect($booking->status)->toBe(BookingStatus::Confirmed);

    $cancellation = $booking->cancellationRequest;
    expect($cancellation->status)->toBe(CancellationStatus::Rejected);
    expect($cancellation->handled_note)->toContain('terlewat');
    expect($cancellation->refund_amount)->toBe(0);
});

test('staff cannot approve cancellation without pending request', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    cancelBooking($user, ['code' => 'TK-APR03']);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-APR03/batal/setujui')
        ->assertSessionHas('error');

    expect(CancellationRequest::query()->count())->toBe(0);
});

test('staff completes booking with condition report for damaged equipment', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-DONE1']);
    $equipmentId = $booking->items()->first()->equipment_id;

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-DONE1/selesai', [
            'reports' => [
                (string) $equipmentId => [
                    'condition' => 'damaged',
                    'qty' => 1,
                    'note' => 'Batang tenda patah satu.',
                    'replacement_fee' => 300000,
                ],
            ],
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe(BookingStatus::Completed);

    $report = ConditionReport::query()->where('booking_id', $booking->id)->first();
    expect($report)->not->toBeNull();
    expect($report->equipment_condition)->toBe(EquipmentCondition::Damaged);
    expect($report->qty)->toBe(1);
    expect($report->replacement_fee)->toBe(300000);
    expect($report->note)->toContain('patah');
});

test('completing without report data marks all items good', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-DONE2']);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-DONE2/selesai')
        ->assertSessionHas('success');

    $reports = ConditionReport::query()->where('booking_id', $booking->id)->get();
    expect($reports)->toHaveCount(1);
    expect($reports->first()->equipment_condition)->toBe(EquipmentCondition::Good);
    expect($reports->first()->replacement_fee)->toBe(0);
});

test('completing booking checks off the handover checklist', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-DONE3']);
    HandoverChecklist::query()->create([
        'booking_id' => $booking->id,
        'items' => ['2x Tenda — kondisi baik saat serah terima'],
        'checked_at' => null,
    ]);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-DONE3/selesai')
        ->assertSessionHas('success');

    expect($booking->refresh()->checklist->checked_at)->not->toBeNull();
});

test('confirming booking creates handover checklist', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-CONF2', 'status' => BookingStatus::Pending]);

    $this->actingAs($staff)
        ->post('/staff/reservasi/TK-CONF2/konfirmasi')
        ->assertSessionHas('success');

    $checklist = HandoverChecklist::query()->where('booking_id', $booking->id)->first();
    expect($checklist)->not->toBeNull();
    expect($checklist->checked_at)->toBeNull();
    expect($checklist->items)->toHaveCount(1);
});

test('user sees cancellation request status on booking detail', function () {
    $user = User::factory()->role(Role::User)->create();
    $booking = cancelBooking($user, ['code' => 'TK-VIEW1']);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Alasan pengajuan pembatalan user.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($user)
        ->get('/user/reservasi/TK-VIEW1')
        ->assertOk()
        ->assertSee('Pengajuan Pembatalan')
        ->assertSee('Alasan pengajuan pembatalan user.')
        ->assertDontSee('Ajukan Pembatalan');
});

test('staff sees pending cancellation request on booking detail', function () {
    $user = User::factory()->role(Role::User)->create();
    $staff = cancelStaff();
    $booking = cancelBooking($user, ['code' => 'TK-VIEW2']);
    $booking->cancellationRequests()->create([
        'user_id' => $user->id,
        'reason' => 'Menunggu keputusan staff untuk pembatalan.',
        'status' => CancellationStatus::Pending,
    ]);

    $this->actingAs($staff)
        ->get('/staff/reservasi/TK-VIEW2')
        ->assertOk()
        ->assertSee('Pengajuan Pembatalan')
        ->assertSee('Menunggu keputusan staff untuk pembatalan.')
        ->assertSee('Setujui');
});

test('guest cannot request cancellation', function () {
    $user = User::factory()->role(Role::User)->create();
    cancelBooking($user, ['code' => 'TK-GUEST2']);

    $this->post('/user/reservasi/TK-GUEST2/batal', ['reason' => 'Tamu tidak boleh membatalkan reservasi.'])
        ->assertRedirect('/login');
});
