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
        // ... Rules standar yang tadi ...
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'has_variant' => 'required|boolean',
            'variants' => 'required|array|min:1',
            'variants.*.name' => 'nullable|string',
            
            // Hapus rule 'min:0' disini biar gak double message,
            // atau biarin aja buat basic check.
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.cost_price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|numeric|min:0',
        ];

        // Logic SKU Unik (Yang tadi kita buat)
        if ($this->has('variants')) {
            foreach ($this->variants as $index => $variant) {
                $variantId = $variant['id'] ?? null;
                $rules["variants.{$index}.sku"] = [
                    'nullable',
                    'string',
                    'max:50',
                    Rule::unique('product_variants', 'sku')
                        ->ignore($variantId)
                        ->whereNull('deleted_at')
                ];
            }
        }

        return $rules;
    }

    // --- LOGIC TAMBAHAN DISINI (Business Logic Validation) ---
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $variants = $this->input('variants', []);

            foreach ($variants as $index => $variant) {
                $cost = (float) ($variant['cost_price'] ?? 0);
                $price = (float) ($variant['price'] ?? 0);

                // CEK 1: Validasi Anti Boncos
                if ($cost > $price) {
                    // Kita tandain error field spesifik biar merah di form
                    $validator->errors()->add(
                        "variants.{$index}.cost_price", 
                        "Modal tidak boleh lebih besar dari Harga Jual!"
                    );
                }
                
                // CEK 2: Peringatan Margin Tipis (Opsional, kalau mau premium banget)
                // Misal: kalau untung < 100 perak, tolak.
                
                if (($price - $cost) < 100) {
                     $validator->errors()->add(
                        "variants.{$index}.price", 
                        "Margin terlalu tipis, naikkan harga jual!"
                    );
                }
                
            }
        });
    }

    public function messages()
    {
        return [
            'variants.*.sku.unique' => 'SKU sudah terpakai.',
            'variants.*.price.required' => 'Harga jual wajib diisi.',
            'variants.*.cost_price.required' => 'Harga modal wajib diisi.',
        ];
    }
}