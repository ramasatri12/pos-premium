<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Enums\MutationType; // Pastikan Enum ini ada/sesuai
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionService
{
    public function createTransaction($userData, array $payload)
    {
        return DB::transaction(function () use ($userData, $payload) {
            
            // 1. Hitung Ulang Total (Validasi Server Side)
            // Jangan percaya 100% data total dari frontend
            $calculatedTotal = 0;
            $itemsToInsert = [];

            foreach ($payload['items'] as $item) {
                // Lock row variant biar gak ada race condition (rebutan stok)
                $variant = ProductVariant::lockForUpdate()->find($item['variant_id']);

                if (!$variant) {
                    throw new Exception("Produk {$item['name']} tidak ditemukan.");
                }

                if ($variant->stock < $item['qty']) {
                    throw new Exception("Stok {$item['name']} tidak cukup. Sisa: {$variant->stock}");
                }

                // Hitung subtotal per item
                $price = $variant->price; // Pakai harga DB, bukan harga kiriman frontend (Anti hack)
                $subtotal = $price * $item['qty'];
                $calculatedTotal += $subtotal;

                // Kurangi Stok
                $variant->stock -= $item['qty'];
                $variant->save();

                // Catat Mutasi Stok (Log History)
                // Anggap kita punya MutationType::SALE atau pakai 'out'
                StockMutation::create([
                    'product_variant_id' => $variant->id,
                    'user_id' => $userData->id,
                    'type' => 'out', // Sesuaikan dengan Enum MutationType kamu
                    'amount' => $item['qty'],
                    'current_stock' => $variant->stock,
                    'note' => 'Penjualan POS',
                    // Nanti di-update reference_id nya setelah transaction header jadi
                ]);

                // Siapkan data detail
                $itemsToInsert[] = [
                    'product_variant_id' => $variant->id,
                    
                    'product_name' => $item['name'] . ($item['variant_name'] ? ' (' . $item['variant_name'] . ')' : ''),
                    
                    'product_sku' => $variant->sku, 
                    
                    'cost_price' => $variant->cost_price, 
                    'price' => $price, 
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            // 2. Simpan Header Transaksi
            $transaction = Transaction::create([
                'user_id' => $userData->id,
                'customer_id' => $payload['customer_id'] ?? null,
                'total_amount' => $calculatedTotal,
                'tax_amount' => 0, // Nanti dikembangkan
                'discount_amount' => 0, // Nanti dikembangkan
                'grand_total' => $calculatedTotal, // Bisa dikurang diskon nanti
                'pay_amount' => $payload['pay_amount'],
                'change_amount' => $payload['pay_amount'] - $calculatedTotal,
                'payment_method' => $payload['payment_method'],
                'status' => 'paid', // Karena POS, asumsi lunas
                'note' => $payload['note'] ?? null,
                'transaction_date' => now(),
            ]);

            // 3. Simpan Detail Items
            // Kita pakai createMany biar rapi
            $transaction->details()->createMany($itemsToInsert);

            // Update reference ID di mutasi stok tadi (biar tau mutasi ini gara2 invoice mana)
            // Ini opsional kalau mau detail banget, tapi bagus buat tracking.
            StockMutation::where('created_at', '>=', now()->subSeconds(5))
                ->where('user_id', $userData->id)
                ->where('note', 'Penjualan POS')
                ->whereNull('reference_id')
                ->update(['reference_id' => $transaction->invoice_no]);

            return $transaction;
        });
    }
}