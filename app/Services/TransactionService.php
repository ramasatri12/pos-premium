<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class TransactionService
{
    public function createTransaction($userData, array $payload)
    {
        return DB::transaction(function () use ($userData, $payload) {
            
            $timestamp = Carbon::now();
            
            $items = collect($payload['items'])->sortBy('variant_id');
            $variantIds = $items->pluck('variant_id')->unique()->toArray();

            // 2. LOCKING & FETCHING
            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $calculatedTotal = 0;
            $detailsToInsert = [];
            $mutationsToInsert = [];

            foreach ($items as $item) {
                $variantId = $item['variant_id'];
                $qtyRequest = $item['qty'];

                if (!$variants->has($variantId)) {
                    throw new Exception("Produk dengan ID {$variantId} tidak ditemukan (mungkin sudah dihapus).");
                }

                $variant = $variants[$variantId];

                if ($variant->stock < $qtyRequest) {
                    throw new Exception("Stok {$variant->product->name} tidak mencukupi. Sisa: {$variant->stock}");
                }

                $price = $variant->price; 
                $subtotal = $price * $qtyRequest;
                $calculatedTotal += $subtotal;

                $productFullName = $variant->product->name;
                if (!empty($variant->name) && $variant->name !== 'Default') {
                    $productFullName .= ' - ' . $variant->name;
                }

                $detailsToInsert[] = [
                    'product_variant_id' => $variant->id,
                    'product_name'       => $productFullName,
                    'product_sku'        => $variant->sku,
                    'cost_price'         => $variant->cost_price,
                    'price'              => $price,
                    'qty'                => $qtyRequest,
                    'subtotal'           => $subtotal,
                    'created_at'         => $timestamp,
                    'updated_at'         => $timestamp,
                ];

                $variant->stock -= $qtyRequest;
            }

            $transaction = Transaction::create([
                'user_id'          => $userData->id,
                'customer_id'      => $payload['customer_id'] ?? null,
                'total_amount'     => $calculatedTotal,
                'tax_amount'       => 0,
                'discount_amount'  => 0, 
                'grand_total'      => $calculatedTotal, 
                'cash_amount'      => $payload['cash_amount'],
                'change_amount'    => $payload['cash_amount'] - $calculatedTotal,
                'payment_method'   => $payload['payment_method'],
                'status'           => 'paid', 
                'note'             => $payload['note'] ?? null,
                'transaction_date' => $timestamp,
            ]);

            foreach ($variants as $variant) {
                $variant->save(); 

                $totalQtySold = $items->where('variant_id', $variant->id)->sum('qty');

                $mutationsToInsert[] = [
                    'product_variant_id' => $variant->id,
                    'user_id'            => $userData->id,
                    'type'               => 'out', 
                    'amount'             => $totalQtySold,
                    'current_stock'      => $variant->stock,
                    'note'               => 'Penjualan POS',
                    'reference_id'       => $transaction->invoice_no,
                    'created_at'         => $timestamp,
                    'updated_at'         => $timestamp,
                ];
            }

            foreach ($detailsToInsert as &$detail) {
                $detail['transaction_id'] = $transaction->id;
            }

            DB::table('transaction_details')->insert($detailsToInsert);
            DB::table('stock_mutations')->insert($mutationsToInsert);

            return $transaction;
        });
    }

    
    private function generateInvoiceNumber()
    {
        $prefix = 'INV/' . date('Ymd') . '/';
        
        $lastTrx = Transaction::where('invoice_no', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastTrx) {
            return $prefix . '0001';
        }

        $lastNumber = (int) substr($lastTrx->invoice_no, -4);
        return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getHistory(array $params)
    {
        $query = Transaction::with(['user']);
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('user', function($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $sortField = $params['sort_field'] ?? 'created_at';
        $sortDirection = $params['sort_direction'] ?? 'desc';
        $allowedSorts = ['invoice_no', 'created_at', 'grand_total', 'status'];
        
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->latest();
        }

        return $query->simplePaginate($params['limit'] ?? 10);
    }

    public function getDetail($id)
    {
        return Transaction::with(['details', 'user'])->findOrFail($id);
    }
}