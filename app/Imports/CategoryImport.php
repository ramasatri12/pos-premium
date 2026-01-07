<?php

namespace App\Imports;

use App\Models\Category;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CategoryImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        return new Category([
            'name' => $row['nama_kategori'],
            'slug' => Str::slug($row['nama_kategori']),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_kategori' => [
                'required',
                'string',
                'unique:categories,name',
            ],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama_kategori.unique' => 'Nama kategori :input sudah ada di database.',
            'nama_kategori.required' => 'Kolom Nama Kategori tidak boleh kosong.',
        ];
    }
}