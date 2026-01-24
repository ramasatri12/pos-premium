<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'shop_name' => 'Toko Demo POS',
            'shop_address' => 'Jl. Contoh No. 1, Jakarta',
            'shop_phone' => '0812-0000-0000',
            'printer_footer' => 'Terima Kasih atas Kunjungan Anda',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}