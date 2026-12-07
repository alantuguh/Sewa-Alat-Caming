<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo utama (email sebagai kunci, jadi aman dijalankan berulang)
        $demo = [
            ['name' => 'Adnan Admin',  'email' => 'admin@demo.test',      'phone' => '0812-1111-0002', 'password' => 'Admin#2026', 'role' => Role::Admin],
            ['name' => 'Sari Staff',   'email' => 'staff@demo.test',      'phone' => '0812-1111-0003', 'password' => 'Staff#2026', 'role' => Role::Staff],
            ['name' => 'Umar User',    'email' => 'user@demo.test',       'phone' => '0812-1111-0004', 'password' => 'User#2026',  'role' => Role::User],
        ];

        User::query()->where('email', 'superadmin@demo.test')->delete();

        foreach ($demo as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // User acak dari factory: hanya dibuat jika belum ada 3 user non-demo,
        // supaya tidak menumpuk setiap kali seeder dijalankan
        $existingRandom = User::query()
            ->where('email', 'not like', '%@demo.test')
            ->count();

        if ($existingRandom < 3) {
            User::factory()->count(3 - $existingRandom)->create();
        }

        // User nonaktif
        User::query()->updateOrCreate(
            ['email' => 'inactive@demo.test'],
            [
                'name' => 'Rudi Nonaktif',
                'phone' => '0812-1111-0005',
                'password' => Hash::make('Inactive#2026'),
                'role' => Role::User,
                'is_active' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
