<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use Exception;

class TransactionService
{
    public function createTransaction($userData, array $payload)
    {
        return DB::transaction(function () use ($userData, $payload) {
            $timestamp = Carbon::now();
            
            $items = collect($payload['items']);
            $groupedItems = $items->groupBy('variant_id')->map(function ($row) {
                return $row->sum('qty');
            });

            $variantIds = $groupedItems->keys()->toArray();

            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $calculatedTotal = 0;
            $detailsToInsert = [];
            $mutationsToInsert = [];

            foreach ($groupedItems as $variantId => $qtyRequest) {
                if (!$variants->has($variantId)) {
                    throw new Exception("Produk ID {$variantId} tidak ditemukan.");
                }

                $variant = $variants[$variantId];

                if ($variant->stock < $qtyRequest) {
                    throw new Exception("Stok {$variant->product->name} kurang. Sisa: {$variant->stock}, Minta: {$qtyRequest}");
                }

                $price = $variant->price; 
                $subtotal = $price * $qtyRequest;
                $calculatedTotal += $subtotal;

                $productFullName = $variant->product->name . 
                    (($variant->name && $variant->name !== 'Default') ? ' - ' . $variant->name : '');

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

                $mutationsToInsert[] = [
                    'product_variant_id' => $variant->id,
                    'user_id'            => $userData->id,
                    'type'               => 'out', 
                    'amount'             => $qtyRequest,
                    'current_stock'      => $variant->stock - $qtyRequest, 
                    'note'               => 'Penjualan POS',
                    // Reference ID (Invoice) nanti diisi setelah Transaction create
                    'created_at'         => $timestamp,
                    'updated_at'         => $timestamp,
                ];

                $variant->stock -= $qtyRequest;
            }

            $transaction = Transaction::create([
                'user_id'        => $userData->id,
                'customer_id'    => $payload['customer_id'] ?? null,
                'total_amount'   => $calculatedTotal,
                'grand_total'    => $calculatedTotal, // Nanti dikurang diskon jika ada logic voucher
                'cash_amount'    => $payload['cash_amount'],
                'change_amount'  => $payload['cash_amount'] - $calculatedTotal,
                'payment_method' => $payload['payment_method'],
                'status'         => 'paid', 
                'note'           => $payload['note'] ?? null,
                'transaction_date' => $timestamp,
            ]);

            foreach ($detailsToInsert as &$detail) {
                $detail['transaction_id'] = $transaction->id;
            }
            
            foreach ($mutationsToInsert as &$mutation) {
                $mutation['reference_id'] = $transaction->invoice_no;
            }

            DB::table('transaction_details')->insert($detailsToInsert);
            DB::table('stock_mutations')->insert($mutationsToInsert);
            
            foreach ($variants as $variant) {
                $variant->save(); 
            }

            return $transaction;
        });
    }

    public function searchForPos(?string $keyword, ?string $categoryId, int $limit = 20): Collection
    {
        $query = Product::query()
                ->select('products.*')
                ->with(['category', 'variants'])
                ->leftJoin('product_variants', 'products.id', '=', 'product_variants.product_id')
                ->where('products.is_active', true)
                ->groupBy('products.id');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('products.name', 'like', "%{$keyword}%")
                ->orWhere('product_variants.sku', 'like', "{$keyword}%")
                ->orWhere('product_variants.barcode', '=', $keyword);
            });
        }

        if ($categoryId) {
            $query->where('products.category_id', $categoryId);
        }

        return $query->latest('products.created_at')->limit($limit)->get();
    }
    
    public function getHistory(array $params)
    {
        $query = Transaction::with(['cashier']);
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
        return Transaction::with(['details', 'cashier'])->findOrFail($id);
    }
}