<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\MutationType;
use Illuminate\Validation\Rules\Enum;

class StoreAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Nanti bisa pasang gate: $this->user()->can('adjust stock')
    }

    public function rules(): array
    {
        return [
            'product_variant_id' => 'required|exists:product_variants,id',
            'type' => ['required', new Enum(MutationType::class)], 
            'amount' => 'required|numeric|min:0.01',
            'note' => 'required|string|max:255',
        ];
    }
}