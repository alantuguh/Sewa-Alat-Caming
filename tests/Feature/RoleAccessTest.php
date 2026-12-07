<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest is redirected to login for authenticated area', function () {
    $this->get('/user/dashboard')->assertRedirect('/login');
});

test('user can only access user area', function () {
    $user = User::factory()->role(Role::User)->create();
    $this->actingAs($user);

    $this->get('/user/dashboard')->assertOk();
    $this->get('/staff')->assertForbidden();
    $this->get('/admin')->assertForbidden();
});

test('staff inherits user area and can access staff area only', function () {
    $user = User::factory()->role(Role::Staff)->create();
    $this->actingAs($user);

    $this->get('/staff')->assertOk();
    $this->get('/admin')->assertForbidden();
});

test('admin inherits staff area and can access admin area', function () {
    $user = User::factory()->role(Role::Admin)->create();
    $this->actingAs($user);

    $this->get('/staff')->assertOk();
    $this->get('/admin')->assertOk();
});

test('role hierarchy matches hasAtLeast', function () {
    $admin = Role::Admin;
    foreach (Role::cases() as $role) {
        expect($role->hasAtLeast($admin))->toBe($role === Role::Admin);
    }
    expect(Role::Admin->hasAtLeast(Role::Staff))->toBeTrue()
        ->and(Role::Staff->hasAtLeast(Role::Admin))->toBeFalse()
        ->and(Role::User->hasAtLeast(Role::User))->toBeTrue();
});
