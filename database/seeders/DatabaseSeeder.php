<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DemoUserSeeder::class,
            CatalogSeeder::class,
            ArticleSeeder::class,
            BookingSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
