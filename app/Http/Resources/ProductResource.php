<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $minPrice = $this->variants->min('price');
        $maxPrice = $this->variants->max('price');
        $totalStock = $this->variants->sum('stock');
        
        $mainSku = $this->variants->first()?->sku ?? '-';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => (float) $minPrice, 
            'sku' => $mainSku, 
            'category_id' => $this->category_id,
            'category_name' => $this->category->name,
            'image_url' => $this->image ? asset('storage/' . $this->image) : null,
            'has_variant' => $this->has_variant,
            'description' => $this->description,
            'stats' => [
                'total_stock' => (float) $totalStock,
                'price_formatted' => $minPrice == $maxPrice 
                    ? number_format($minPrice, 0, ',', '.') 
                    : number_format($minPrice, 0, ',', '.') . ' - ' . number_format($maxPrice, 0, ',', '.'),
            ],

            'raw_variants' => $this->variants->map(function($v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'sku' => $v->sku,
                    'cost_price' => (float) $v->cost_price,
                    
                    'price' => (float) $v->price,
                    
                    'stock' => (float) $v->stock,
                    'min_stock' => (float) $v->min_stock,
                ];
            }),
        ];
    }
}