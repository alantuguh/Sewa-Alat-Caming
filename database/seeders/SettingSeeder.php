<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->where('role', Role::Admin)->value('id');

        $settings = [
            'business_name' => 'TendaKu Adventure',
            'business_email' => 'halo@tendaku.test',
            'business_phone' => '0812-0000-2026',
            'business_address' => 'Jl. Merapi No. 12, Sleman, DIY',
            'operational_hours' => '08.00 - 20.00 WIB',
            'cancellation_deadline_days' => '2',
            'default_refund_percentage' => '70',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value, $adminId);
        }
    }
}
