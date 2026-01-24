<?php

namespace App\Http\Controllers;

use App\Services\TransactionService;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(Request $request)
    {
        if ($request->wantsJson() || $request->get('mode') === 'json') {
            
            $transactions = $this->transactionService->getHistory($request->all());

            $transactions->getCollection()->transform(function ($trx) {
                return [
                    'id' => $trx->id,
                    'invoice_no' => $trx->invoice_no,
                    'date_fmt' => $trx->created_at->format('d M Y H:i'), 
                    'cashier_name' => $trx->cashier->name ?? '-',
                    'payment_method' => strtoupper($trx->payment_method),
                    'grand_total_fmt' => 'Rp ' . number_format($trx->grand_total, 0, ',', '.'),
                    'status' => $trx->status,
                ];
            });

            return response()->json($transactions);
        }

        return view('transactions.index');
    }

    public function show($id)
    {
        $trx = $this->transactionService->getDetail($id);
        return response()->json([
            'id' => $trx->id,
            'invoice_no' => $trx->invoice_no,
            'date_fmt' => $trx->created_at->format('d M Y H:i'),
            'cashier_name' => $trx->cashier->name ?? '-',
            'payment_method' => strtoupper($trx->payment_method),
            'status' => $trx->status,
            'grand_total_fmt' => 'Rp ' . number_format($trx->grand_total, 0, ',', '.'),
            'pay_amount_fmt' => 'Rp ' . number_format($trx->cash_amount, 0, ',', '.'),
            'change_amount_fmt' => 'Rp ' . number_format($trx->change_amount, 0, ',', '.'),
            'items' => $trx->details->map(function($item) {
                return [
                    'product_name' => $item->product_name,
                    'qty' => (float) $item->qty,
                    'price_fmt' => 'Rp ' . number_format($item->price, 0, ',', '.'),
                    'subtotal_fmt' => 'Rp ' . number_format($item->subtotal, 0, ',', '.'),
                ];
            })
        ]);
    }

    public function print(Transaction $transaction)
    {
        $transaction->load(['details', 'cashier']);
        
        return view('transactions.print', compact('transaction'));
    }
}