<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('equipments')->insert([
            [
                'name' => 'Tenda Dome 4 Orang',
                'category' => 'Tenda',
                'description' => 'Tenda camping kapasitas empat orang, cocok untuk kegiatan outdoor.',
                'price_per_day' => 35000,
                'stock' => 5,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tas Carrier 60L',
                'category' => 'Tas',
                'description' => 'Tas carrier untuk membawa perlengkapan perjalanan dan pendakian.',
                'price_per_day' => 25000,
                'stock' => 8,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sleeping Bag',
                'category' => 'Perlengkapan Tidur',
                'description' => 'Kantong tidur untuk menemani istirahat saat camping.',
                'price_per_day' => 15000,
                'stock' => 10,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
