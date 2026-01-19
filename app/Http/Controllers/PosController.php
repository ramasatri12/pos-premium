<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\TransactionDetail;
use App\Services\TransactionService;
use App\Http\Resources\ProductResource;
use App\Http\Requests\Transaction\StoreTransactionRequest;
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
        $products = $this->transactionService->searchForPos(
            keyword: $request->search,
            categoryId: $request->category_id
        );

        return ProductResource::collection($products);
    }

    public function store(StoreTransactionRequest $request)
    {
        try {
            $transaction = $this->transactionService->createTransaction(
                userData: auth()->user(), 
                payload: $request->validated() 
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi Berhasil!',
                'data' => [
                    'id' => $transaction->id,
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