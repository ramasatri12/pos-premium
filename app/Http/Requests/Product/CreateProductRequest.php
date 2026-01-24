<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'has_variant' => 'required|boolean',
            'variants' => 'required|array|min:1',
            
            'variants.*.id' => 'nullable|string|exists:product_variants,id',
            'variants.*.name' => 'nullable|string|max:100',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.cost_price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|numeric|min:0',
            
            'variants.*.sku' => 'nullable|string|max:50|distinct', 
        ];

        foreach ($this->input('variants', []) as $index => $variant) {
            
            $variantId = $variant['id'] ?? null;
            
            $rules["variants.{$index}.sku"][] = Rule::unique('product_variants', 'sku')
                ->ignore($variantId)
                ->whereNull('deleted_at'); 
        }

        return $rules;
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $variants = $this->input('variants', []);

            foreach ($variants as $index => $variant) {
                $cost = (float) ($variant['cost_price'] ?? 0);
                $price = (float) ($variant['price'] ?? 0);

                if ($cost > $price) {
                    $validator->errors()->add(
                        "variants.{$index}.cost_price", 
                        "Modal lebih besar dari Harga Jual! (Rugi dong)"
                    );
                }
                
                if ($price > 0 && ($price - $cost) < 100) {
                     $validator->errors()->add(
                        "variants.{$index}.price", 
                        "Margin terlalu tipis (min. Rp 100)"
                    );
                }
            }
        });
    }

    public function messages()
    {
        return [
            'variants.*.sku.unique' => 'SKU ini sudah dipakai produk lain.',
            'variants.*.sku.distinct' => 'SKU tidak boleh kembar dalam satu form.',
            'category_id.required' => 'Wajib pilih kategori.',
            'variants.*.price.required' => 'Harga jual wajib diisi.',
            'variants.*.cost_price.required' => 'Harga modal wajib diisi.',
        ];
    }
}