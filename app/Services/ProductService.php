<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Enums\MutationType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class ProductService
{

    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            $imagePath = null;
            if (isset($data['image']) && $data['image']) {
                $imagePath = $data['image']->store('products', 'public');
            }

            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
                'has_variant' => $data['has_variant'] ?? false,
                'is_active' => true,
            ]);

            foreach ($data['variants'] as $variantData) {
                $sku = $variantData['sku'] ?? $this->generateSku($product->name, $variantData['name'] ?? null);

                $variant = $product->variants()->create([
                    'name' => $variantData['name'] ?? null, 
                    'sku' => $sku,
                    'barcode' => $variantData['barcode'] ?? null,
                    'unit' => $variantData['unit'] ?? 'Pcs', 
                    'cost_price' => $variantData['cost_price'] ?? 0,
                    'price' => $variantData['price'] ?? 0,
                    'stock' => $variantData['stock'] ?? 0,
                    'min_stock' => $variantData['min_stock'] ?? 5,
                ]);

                if (($variantData['stock'] ?? 0) > 0) {
                    StockMutation::create([
                        'product_variant_id' => $variant->id,
                        'user_id' => auth()->id(),
                        'type' => MutationType::STOCK_IN,
                        'amount' => $variantData['stock'],
                        'current_stock' => $variantData['stock'],
                        'note' => 'Stok awal produk baru',
                    ]);
                }
            }
        });
    }

    public function updateProduct(Product $product, array $data)
    {
        return DB::transaction(function () use ($product, $data) {
            if (isset($data['image']) && $data['image']) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $product->image = $data['image']->store('products', 'public');
                $product->save();
            }

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'has_variant' => $data['has_variant'] ?? false,
            ]);

            // 3. Handle Variants (Sync Logic)
            
            $submittedVariantIds = collect($data['variants'])
                ->pluck('id')
                ->filter()
                ->toArray();

            $product->variants()->whereNotIn('id', $submittedVariantIds)->delete();

            foreach ($data['variants'] as $variantData) {
                
                $sku = $variantData['sku'] ?? $this->generateSku($product->name, $variantData['name'] ?? null);
                
                $payload = [
                    'name' => $variantData['name'] ?? null,
                    'sku' => $sku,
                    'barcode' => $variantData['barcode'] ?? null,
                    'unit' => $variantData['unit'] ?? 'Pcs',
                    'cost_price' => $variantData['cost_price'] ?? 0,
                    'price' => $variantData['price'] ?? 0,
                    'min_stock' => $variantData['min_stock'] ?? 5,
                    // Note: Stok sebaiknya tidak diupdate langsung dari sini jika sudah running,
                    // tapi untuk fase awal ini kita update saja.
                ];

                if (isset($variantData['id']) && $variantData['id']) {
                    $variant = ProductVariant::find($variantData['id']);
                    if($variant) $variant->update($payload);
                } else {
                    $variant = $product->variants()->create($payload);

                    if (($variantData['stock'] ?? 0) > 0) {
                        StockMutation::create([
                            'product_variant_id' => $variant->id,
                            'user_id' => auth()->id(),
                            'type' => MutationType::STOCK_IN,
                            'amount' => $variantData['stock'],
                            'current_stock' => $variantData['stock'],
                            'note' => 'Penambahan varian baru saat edit',
                        ]);
                    }
                }
            }

            return $product;
        });
    }

    public function deleteProduct(Product $product)
    {
        if ($product->transactionItems()->exists()) {
            throw new \Exception("Produk tidak bisa dihapus karena sudah ada riwayat transaksi. Silakan non-aktifkan saja.");
        }
        return DB::transaction(function () use ($product) {
            $product->variants()->delete();
            $product->delete();
            return true;
        });
    }

    public function adjustStock(array $data)
    {
        return DB::transaction(function () use ($data) {
            $variant = ProductVariant::lockForUpdate()->find($data['product_variant_id']);

            $amount = (float) $data['amount'];
            $type = MutationType::tryFrom($data['type']);

            $isAddition = in_array($type, [MutationType::STOCK_IN, MutationType::ADJUSTMENT_PLUS]);
            $isSubtraction = in_array($type, [MutationType::STOCK_OUT, MutationType::ADJUSTMENT_MINUS]);

            if ($isSubtraction) {
                if ($variant->stock < $amount) {
                    throw new \Exception("Stock tidak cukup! Sisa stock: {$variant->stock}");
                }
                $variant->stock -= $amount;
            } else if ($isAddition) {
                $variant->stock += $amount;
            }

            $variant->save();

            StockMutation::create([
                'product_variant_id' => $variant->id,
                'user_id' => auth()->id(),
                'type' => $type,
                'amount' => $amount,
                'current_stock' => $variant->stock, 
                'note' => $data['note'],
                'reference_id' => null 
            ]);

            return $variant;
        });
    }

    private function generateSku($productName, $variantName = null)
    {
        $prefix = Str::slug(substr($productName, 0, 3));
        $varCode = $variantName ? '-' . Str::slug(substr($variantName, 0, 3)) : '';
        $random = strtoupper(Str::random(4));
        
        return strtoupper("{$prefix}{$varCode}-{$random}");
    }

}