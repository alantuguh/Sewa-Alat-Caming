<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $tenda = Category::create(['name' => 'Tenda & Shelter']);
        $tidur = Category::create(['name' => 'Tidur & Matras']);
        $mebel = Category::create(['name' => 'Perabot Camping']);
        $listrik = Category::create(['name' => 'Lampu & Kelistrikan']);
        $perabot = Category::create(['name' => 'Ransel & Tas']);
        $masak = Category::create(['name' => 'Kompor & Masak']);

        $equipment = [
            // Tenda & shelter
            ['Tenda Dome Kapasitas 4 Orang', $tenda->id, 75000, 100000, 1500000, 10,
                'Tenda dome double layer, tahan angin dan gerimis. Cocok untuk keluarga.', 'images/equipment/tenda-dome-4.jpg'],
            ['Tenda Dome Kapasitas 2 Orang', $tenda->id, 60000, 80000, 1200000, 12,
                'Ringan (2.1 kg), ideal untuk pendakian dan camping ground.', 'images/equipment/tenda-dome-2.jpg'],
            ['Tenda Tunnel Kapasitas 6 Orang', $tenda->id, 120000, 150000, 2500000, 4,
                'Ruang lega dengan dua pintu, dilengkapi flysheet penuh.', 'images/equipment/tenda-tunnel.jpg'],
            ['Flysheet 3x4 Meter', $tenda->id, 30000, 40000, 350000, 6,
                'Pelindung ekstra dari hujan dan matahari di area aktivitas.', 'images/equipment/flysheet.jpg'],
            // Tidur & matras
            ['Sleeping Bag Polar', $tidur->id, 20000, 25000, 200000, 15,
                'Hangat sampai suhu 5C, mudah dibawa dengan kompresi.', 'images/equipment/sleeping-bag.jpg'],
            ['Matras Camping Duplex', $tidur->id, 15000, 20000, 120000, 15,
                'Inflatable duplex, tebal 5 cm, dilengkapi kantong.', 'images/equipment/matras.jpg'],
            // Perabot Camping
            ['Meja Lipat Camping', $mebel->id, 25000, 30000, 300000, 10,
                'Meja aluminium kokoh, ringan dan mudah dibawa.', 'images/equipment/meja-lipat.jpg'],
            ['Kursi Lipat Camping', $mebel->id, 15000, 20000, 250000, 12,
                'Kursi fishing dengan sandaran tidak licin, max 120 kg.', 'images/equipment/kursi-lipat.jpg'],
            // Lampu & kelistrikan
            ['Lampu Tenda LED Rechargeable', $listrik->id, 15000, 20000, 150000, 20,
                'Tiga mode cahaya, tahan 12 jam pemakaian.', 'images/equipment/lampu-tenda.jpg'],
            ['Powerbank 10.000mAh Dual Port', $listrik->id, 20000, 30000, 250000, 8,
                'Output dual port, tahan cipratan air.', 'images/equipment/powerbank.jpg'],
            // Ransel & tas
            ['Ransel Carrier 60 Liter + Rain Cover', $perabot->id, 50000, 60000, 800000, 8,
                'Backframe福祉 nyaman untuk long hike.', 'images/equipment/carrier.jpg'],
            // Kompor & masak
            ['Kompor Portable Gas', $masak->id, 35000, 50000, 400000, 8,
                'Termasuk gas kaleng 220g, dilengkapi piezo igniter.', 'images/equipment/kompor.jpg'],
            ['Nesting Set Peralatan Masak', $masak->id, 25000, 30000, 350000, 6,
                'Panci, wajan, dan teko untuk 4 orang, termasuk spatula.', 'images/equipment/nesting.jpg'],
        ];

        $equipmentIdByName = [];
        foreach ($equipment as $item) {
            [$name, $categoryId, $rate, $deposit, $replacement, $stock, $desc, $image] = $item;
            $created = Equipment::query()->create([
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $desc,
                'image_path' => $image,
                'total_stock' => $stock,
                'daily_rate' => $rate,
                'deposit_amount' => $deposit,
                'replacement_cost' => $replacement,
                'is_active' => true,
            ]);
            $equipmentIdByName[$name] = $created->id;
        }

        $packages = [
            [
                'name' => 'Paket Solo Camper',
                'description' => 'Semua kebutuhan camping single: tenda, tidur, dan penerangan.',
                'daily_rate' => 90000,
                'items' => [
                    ['Tenda Dome Kapasitas 2 Orang', 1],
                    ['Sleeping Bag Polar', 1],
                    ['Matras Camping Duplex', 1],
                    ['Lampu Tenda LED Rechargeable', 1],
                ],
            ],
            [
                'name' => 'Paket Family Camping (4 Orang)',
                'description' => 'Camping keluarga berenang nyaman: tenda 4P, meja kursi, dan dapur.',
                'daily_rate' => 250000,
                'items' => [
                    ['Tenda Dome Kapasitas 4 Orang', 1],
                    ['Sleeping Bag Polar', 4],
                    ['Matras Camping Duplex', 4],
                    ['Meja Lipat Camping', 1],
                    ['Kursi Lipat Camping', 4],
                    ['Lampu Tenda LED Rechargeable', 2],
                ],
            ],
            [
                'name' => 'Paket Rombongan (8 Orang)',
                'description' => 'Untuk komunitas event berencana: dua tenda, dapur lengkap, dan perabot.',
                'daily_rate' => 450000,
                'items' => [
                    ['Tenda Tunnel Kapasitas 6 Orang', 1],
                    ['Tenda Dome Kapasitas 2 Orang', 2],
                    ['Sleeping Bag Polar', 8],
                    ['Matras Camping Duplex', 8],
                    ['Meja Lipat Camping', 2],
                    ['Kursi Lipat Camping', 6],
                    ['Lampu Tenda LED Rechargeable', 4],
                    ['Kompor Portable Gas', 1],
                    ['Nesting Set Peralatan Masak', 1],
                ],
            ],
        ];

        foreach ($packages as $package) {
            $created = Package::query()->create([
                'name' => $package['name'],
                'description' => $package['description'],
                'daily_rate' => $package['daily_rate'],
            ]);

            foreach ($package['items'] as [$name, $qty]) {
                $created->items()->create([
                    'equipment_id' => $equipmentIdByName[$name],
                    'qty' => $qty,
                ]);
            }
        }
    }
}
