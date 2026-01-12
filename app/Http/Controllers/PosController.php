<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\TransactionDetail;
use App\Services\TransactionService;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class PosController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index()
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        
        return view('pos.index', compact('categories'));
    }

    public function search(Request $request)
    {
        $query = Product::with(['category', 'variants'])
            ->where('is_active', true); 
        if ($search = $request->search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('variants', function($v) use ($search) {
                      $v->where('sku', 'like', "$search%")
                        ->orWhere('barcode', $search);
                  });
            });
        }
        
        if ($catId = $request->category_id) {
            $query->where('category_id', $catId);
        }

        $products = $query->latest()->limit(20)->get();

        return ProductResource::collection($products);
    }

    public function store(Request $request){
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.qty' => 'required|numeric|min:1',
            'cash_amount' => 'required|numeric',
            'payment_method' => 'required|in:cash,qris,transfer',
        ]);

        try {
            $transaction = $this->transactionService->createTransaction(
                auth()->user(), 
                $request->all()
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi Berhasil!',
                'data' => [
                    'invoice_no' => $transaction->invoice_no,
                    'change' => $transaction->change_amount,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 422);
        }
    }
}