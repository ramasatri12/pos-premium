<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $realCategories = [
            'Makanan Berat', 'Minuman Dingin', 'Minuman Kopi', 'Aneka Snack', 
            'Bahan Baku', 'Sembako', 'Rokok & Tembakau',
            'Jasa Service Ringan', 'Jasa Service Berat', 'Ganti Oli',
            'Alat Tulis Kantor', 'Perlengkapan Rumah', 'Elektronik',
            'Pulsa & Token', 'Obat-obatan'
        ];

        $data = [];
        foreach ($realCategories as $cat) {
            $data[] = [
                'name' => $cat,
                'slug' => Str::slug($cat),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        for ($i = 1; $i <= 40; $i++) {
            $name = "Kategori Tambahan $i";
            $data[] = [
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now()->subDays($i),
                'updated_at' => now()->subDays($i),
            ];
        }

        Category::insert($data);
    }
}