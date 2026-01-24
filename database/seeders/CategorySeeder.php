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
            'Semen & Pasir', 'Besi & Logam', 'Kayu & Papan', 'Batu Bata & Ringan',
            'Atap & Plafon', 'Cat & Perlengkapan', 'Keramik & Granit',
            'Pipa & Fitting', 'Kelistrikan', 'Kunci & Grendel',
            'Sanitasi & Kran', 'Alat Pertukangan', 'Baut & Paku',
            'Perekat & Sealant', 'Tangga & Safety'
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

        Category::insert($data);
    }
}
