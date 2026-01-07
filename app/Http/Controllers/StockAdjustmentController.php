<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreAdjustmentRequest;
use App\Services\ProductService;
use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function store(StoreAdjustmentRequest $request)
    {
        try {
            $this->productService->adjustStock($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Stok berhasil disesuaikan!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 422); 
        }
    }

    public function history(Product $product)
    {
        $mutations = StockMutation::whereHas('variant', function($q) use ($product) {
            $q->where('product_id', $product->id);
        })
        ->with(['variant', 'user'])
        ->latest()
        ->paginate(10);

        return response()->json($mutations);
    }
}