<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Article;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\User;

function adminActor(): User
{
    return User::factory()->role(Role::Admin)->create();
}

function sampleCatalog(User $author): array
{
    $category = Category::query()->create(['name' => 'Tenda '.uniqid()]);
    $equipment = Equipment::query()->create([
        'category_id' => $category->id,
        'name' => 'Alat Uji '.uniqid(),
        'total_stock' => 3,
        'daily_rate' => 50000,
        'deposit_amount' => 40000,
        'replacement_cost' => 500000,
        'is_active' => true,
    ]);
    $package = Package::query()->create([
        'name' => 'Paket Uji '.uniqid(),
        'daily_rate' => 80000,
    ]);
    $package->items()->create(['equipment_id' => $equipment->id, 'qty' => 1]);
    $article = Article::query()->create([
        'title' => 'Artikel Uji '.uniqid(),
        'slug' => 'artikel-uji-'.uniqid(),
        'content' => 'Isi artikel untuk pengujian.',
        'is_published' => true,
        'author_id' => $author->id,
    ]);

    return [$category, $equipment, $package, $article];
}

test('admin can open all CRUD pages', function () {
    $admin = adminActor();
    [$category, $equipment, $package, $article] = sampleCatalog($admin);

    $this->actingAs($admin);

    foreach ([
        '/admin/kategori',
        '/admin/kategori/create',
        '/admin/kategori/'.$category->id.'/edit',
        '/admin/alat',
        '/admin/alat/create',
        '/admin/alat/'.$equipment->id.'/edit',
        '/admin/paket',
        '/admin/paket/create',
        '/admin/paket/'.$package->id.'/edit',
        '/admin/artikel',
        '/admin/artikel/create',
        '/admin/artikel/'.$article->id.'/edit',
        '/admin/pengguna',
    ] as $uri) {
        $this->get($uri)->assertOk();
    }
});

test('admin can create, update, and delete a category', function () {
    $this->actingAs(adminActor());

    $this->post('/admin/kategori', ['name' => 'Kompor'])->assertRedirect('/admin/kategori');
    $this->assertDatabaseHas('categories', ['name' => 'Kompor']);

    $category = Category::query()->where('name', 'Kompor')->firstOrFail();

    $this->put('/admin/kategori/'.$category->id, ['name' => 'Masak'])->assertRedirect('/admin/kategori');
    $this->assertDatabaseHas('categories', ['name' => 'Masak']);

    $this->delete('/admin/kategori/'.$category->id)->assertRedirect('/admin/kategori');
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('admin can create equipment with validation', function () {
    $admin = adminActor();
    $category = Category::query()->create(['name' => 'Tidur']);
    $this->actingAs($admin);

    $this->post('/admin/alat', [
        'category_id' => $category->id,
        'name' => 'Sleeping Bag Baru',
        'total_stock' => 5,
        'daily_rate' => 25000,
        'deposit_amount' => 20000,
        'replacement_cost' => 200000,
        'is_active' => '1',
    ])->assertRedirect('/admin/alat');

    $this->assertDatabaseHas('equipment', ['name' => 'Sleeping Bag Baru', 'is_active' => true]);

    $this->post('/admin/alat', [
        'category_id' => $category->id,
        'name' => '',
        'total_stock' => -1,
        'daily_rate' => 0,
        'deposit_amount' => 0,
        'replacement_cost' => 0,
    ])->assertSessionHasErrors(['name', 'total_stock']);
});

test('admin can create, update, and delete a package with equipment items', function () {
    $admin = adminActor();
    [$category, $equipment] = sampleCatalog($admin);
    $this->actingAs($admin);

    $this->post('/admin/paket', [
        'name' => 'Paket Family Camping',
        'description' => 'Tenda plus matras.',
        'daily_rate' => 120000,
        'items' => [$equipment->id],
        'qty' => [$equipment->id => 2],
    ])->assertRedirect(route('admin.package.index'));

    $package = Package::query()->where('name', 'Paket Family Camping')->first();
    expect($package)->not->toBeNull();
    expect((int) $package->items()->where('equipment_id', $equipment->id)->value('qty'))->toBe(2);
    expect($this->get('/admin/paket')->assertOk()->getContent())->toContain('Paket Family Camping');

    $this->post('/admin/paket', [
        'name' => '',
        'daily_rate' => -5,
        'items' => [],
    ])->assertSessionHasErrors(['name', 'daily_rate']);

    $this->put('/admin/paket/'.$package->id, [
        'name' => 'Paket Family Camping V2',
        'daily_rate' => 150000,
        'items' => [$equipment->id],
        'qty' => [$equipment->id => 3],
    ])->assertRedirect(route('admin.package.index'));

    $package->refresh();
    expect($package->name)->toBe('Paket Family Camping V2');
    expect((int) $package->items()->where('equipment_id', $equipment->id)->value('qty'))->toBe(3);

    $this->delete('/admin/paket/'.$package->id)->assertRedirect(route('admin.package.index'));
    $this->assertDatabaseMissing('packages', ['id' => $package->id]);
});

test('admin can write and publish an article', function () {
    $admin = adminActor();
    $this->actingAs($admin);

    $this->post('/admin/artikel', [
        'title' => 'Tips Jalur Rinjani',
        'excerpt' => 'Ringkasan jalur.',
        'content' => 'Isi lengkap artikel Rinjani.',
        'is_published' => '1',
    ])->assertRedirect('/admin/artikel');

    $this->assertDatabaseHas('articles', ['title' => 'Tips Jalur Rinjani', 'is_published' => true, 'author_id' => $admin->id]);
    $this->assertDatabaseHas('articles', ['slug' => 'tips-jalur-rinjani']);
});

test('admin can toggle user status but not their own', function () {
    $admin = adminActor();
    $target = User::factory()->role(Role::User)->create();
    $this->actingAs($admin);

    $this->patch('/admin/pengguna/'.$target->id.'/status')->assertRedirect();
    $this->assertFalse($target->refresh()->is_active);

    $this->patch('/admin/pengguna/'.$admin->id.'/status')->assertSessionHas('error');
    $this->assertTrue($admin->refresh()->is_active);
});

test('admin can change user role but staff cannot', function () {
    $admin = adminActor();
    $target = User::factory()->role(Role::User)->create();

    $this->actingAs($admin);
    $this->patch('/admin/pengguna/'.$target->id.'/role', ['role' => 'staff'])->assertRedirect()->assertSessionHasNoErrors();
    $this->assertSame(Role::Staff, $target->refresh()->role);

    $staff = User::factory()->role(Role::Staff)->create();
    $this->actingAs($staff);
    $this->patch('/admin/pengguna/'.$target->id.'/role', ['role' => 'user'])->assertForbidden();
});

test('staff can open reservation management and act on pending booking', function () {
    $staff = User::factory()->role(Role::Staff)->create();
    $owner = User::factory()->role(Role::User)->create();
    $booking = Booking::query()->create([
        'code' => 'TK-TEST1',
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

    $this->actingAs($staff);

    $this->get('/staff/reservasi')->assertOk();
    $this->get('/staff/reservasi/TK-TEST1')->assertOk();

    $this->post('/staff/reservasi/TK-TEST1/konfirmasi')->assertRedirect();
    $this->assertSame(BookingStatus::Confirmed, $booking->refresh()->status);

    $this->post('/staff/reservasi/TK-TEST1/selesai')->assertRedirect();
    $this->assertSame(BookingStatus::Completed, $booking->refresh()->status);
});

test('admin can open activity log page', function () {
    $admin = User::factory()->role(Role::Admin)->create();

    $this->actingAs($admin);
    $this->get('/admin/log')->assertOk();
});

test('panel actions are recorded in the activity log and visible to admin', function () {
    $admin = adminActor();
    $categoryName = 'Log Kategori '.uniqid();

    $this->actingAs($admin);
    $this->post('/admin/kategori', ['name' => $categoryName])->assertRedirect('/admin/kategori');

    $this->assertDatabaseHas('activity_logs', [
        'actor_id' => $admin->id,
        'actor_role' => Role::Admin->value,
        'action' => 'category.create',
        'entity' => 'Category',
    ]);

    $this->actingAs($admin);
    $this->get('/admin/log')
        ->assertOk()
        ->assertSee('category.create')
        ->assertSee($admin->name);
});
