<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Laporan Penjualan (Omzet)
     */
    public function getSalesReport($startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end   = Carbon::parse($endDate)->endOfDay();

        $query = Transaction::query()
            ->where('status', 'paid')
            ->whereBetween('created_at', [$start, $end]);

        $summary = [
            'total_revenue' => $query->clone()->sum('grand_total'),
            'total_count'   => $query->clone()->count(),
        ];

        $transactions = $query->with('cashier')
            ->latest()
            ->get(); 

        return compact('summary', 'transactions');
    }

    public function getTopProducts($startDate, $endDate, $limit = 10)
{
    $start = Carbon::parse($startDate)->startOfDay();
    $end   = Carbon::parse($endDate)->endOfDay();

    return TransactionDetail::query()
        ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
        
        ->where('transactions.status', 'paid')
        ->whereBetween('transactions.created_at', [$start, $end])

        ->select(
            'transaction_details.product_variant_id',
            'transaction_details.product_name',
            'transaction_details.product_sku',
            DB::raw('SUM(transaction_details.qty) as total_qty'),
            DB::raw('SUM(transaction_details.subtotal) as total_revenue')
        )
        
        ->with(['variant' => function($q) {
            $q->withTrashed()->select('id', 'name'); 
        }])
        
        ->groupBy(
            'transaction_details.product_variant_id', 
            'transaction_details.product_name', 
            'transaction_details.product_sku'
        )
        
        ->orderByDesc('total_qty')
        ->limit($limit)
        ->get();
    }
}