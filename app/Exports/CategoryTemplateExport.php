<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromArray;

class CategoryTemplateExport implements WithHeadings, ShouldAutoSize, FromArray
{
    public function headings(): array
    {
        return [
            'Nama Kategori',
        ];
    }

    public function array(): array
    {
        return [
            ['Contoh: Makanan Ringan'],
            ['Contoh: Minuman Dingin'],
        ];
    }
}
