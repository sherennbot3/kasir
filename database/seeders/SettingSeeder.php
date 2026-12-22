<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'store_name'     => 'Toko Saya',
            'store_address'  => 'Alamat toko',
            'store_phone'    => '',
            'receipt_footer' => 'Terima kasih atas kunjungan Anda',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
