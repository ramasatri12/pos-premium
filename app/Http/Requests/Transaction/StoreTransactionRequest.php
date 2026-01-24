<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            
            'items.*.variant_id' => [
                'required', 
                'string', 
                Rule::exists('product_variants', 'id')->whereNull('deleted_at')
            ],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            
            'payment_method' => ['required', 'string', Rule::in(['cash', 'qris', 'transfer'])],
            
            'cash_amount' => ['required', 'numeric', 'min:0'],
            
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'Keranjang belanja',
            'items.*.variant_id' => 'Produk',
            'items.*.qty' => 'Jumlah barang',
            'payment_method' => 'Metode pembayaran',
            'cash_amount' => 'Nominal bayar',
            'customer_id' => 'Pelanggan',
        ];
    }

    public function messages(): array
    {
       return [
            // Custom pesan bahasa Indonesia
            'items.required' => 'Keranjang belanja tidak boleh kosong.',
            'items.min' => 'Minimal harus ada 1 barang untuk transaksi.',
            
            'items.*.variant_id.required' => 'Produk wajib dipilih.',
            'items.*.variant_id.string'   => 'Format data produk salah.',
            'items.*.variant_id.exists'   => 'Produk tidak ditemukan atau sudah dihapus.',
            
            'items.*.qty.required' => 'Jumlah barang wajib diisi.',
            'items.*.qty.min'      => 'Jumlah barang minimal 1.',
            'items.*.qty.integer'  => 'Jumlah barang harus angka bulat.',
            
            'cash_amount.min'      => 'Nominal pembayaran tidak valid.',
            'payment_method.in'    => 'Metode pembayaran tidak dikenali.',
        ];
    }
}