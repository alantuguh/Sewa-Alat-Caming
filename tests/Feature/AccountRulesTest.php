<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('public registration always assigns role user regardless of input', function () {
    $data = [
        'name' => 'Coba Register',
        'email' => 'register@demo.test',
        'password' => 'Passw0rd#123',
        'password_confirmation' => 'Passw0rd#123',
    ];

    $this->post('/register', array_merge($data, [
        'role' => Role::Admin->value,
        'is_active' => false,
    ]))->assertValid();

    $user = User::query()->where('email', 'register@demo.test')->first();

    expect($user->role)->toBe(Role::User)
        ->and($user->is_active)->toBeTrue();
});

test('inactive account cannot log in', function () {
    $user = User::factory()->inactive()->create([
        'password' => Hash::make('password'),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('active session of deactivated account is terminated', function () {
    $user = User::factory()->role(Role::User)->create();
    $this->actingAs($user);

    $this->get('/user/dashboard')->assertOk();

    $user->update(['is_active' => false]);

    $this->get('/user/dashboard')->assertRedirect(route('login'));
    $this->assertGuest();
});
