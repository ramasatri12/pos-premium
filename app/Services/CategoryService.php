<?php

namespace App\Services;

use App\Models\Category;
use App\Exports\CategoryTemplateExport;
use App\Imports\CategoryImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class CategoryService {
    
    public function create(array $data)
    {
        return Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']), 
        ]);
    }

    public function update(Category $category, array $data)
    {
        return $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);
    }

    public function delete(Category $category)
    {
        $count = $category->products()->count();

        if ($count > 0) {
            throw new \Exception("Gagal hapus! Kategori ini masih menampung {$count} produk.");
        }

        return $category->delete();
    }

    public function downloadTemplate()
    {
        return Excel::download(new CategoryTemplateExport, 'template_kategori_dealsfroge.xlsx');
    }

    public function importData($file)
    {
        Excel::import(new CategoryImport, $file);
    }
}