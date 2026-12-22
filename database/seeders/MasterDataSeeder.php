<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Makanan', 'Minuman', 'Rumah Tangga', 'Lainnya'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        foreach (['pcs', 'kg', 'liter', 'dus', 'bungkus'] as $name) {
            Unit::firstOrCreate(['name' => $name]);
        }
    }
}
