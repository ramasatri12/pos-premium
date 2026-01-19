<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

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

    public function getStockAnalysis($days = 30)
    {
        $cacheKey = "stock_analysis_" . $days;

        return Cache::remember($cacheKey,  60 * 60 * 6, function () use ($days) {
            $valuation = ProductVariant::query()
            ->selectRaw('
                SUM(stock * cost_price) as total_asset_value,
                SUM(stock * price) as potential_revenue,
                SUM(stock) as total_items
            ')->first();

            $startDate = Carbon::now()->subDays($days);

            $slowMovingItems = ProductVariant::query()->select([
                'product_variants.id',
                'product_variants.product_id',
                'product_variants.name',
                'product_variants.sku',
                'product_variants.stock',
                'product_variants.cost_price',
                'product_variants.price',
            ])->with('product')
            ->leftJoin('transaction_details', 'product_variants.id', '=', 'transaction_details.product_variant_id')
            ->leftJoin('transactions', function($join) use ($startDate) {
                    $join->on('transaction_details.transaction_id', '=', 'transactions.id')
                         ->where('transactions.status', 'paid')
                         ->where('transactions.created_at', '>=', $startDate);
            })->groupBy([
                'product_variants.id',
                'product_variants.product_id',
                'product_variants.name',
                'product_variants.sku',
                'product_variants.stock',
                'product_variants.cost_price',
                'product_variants.price'
            ])->selectRaw('COALESCE(SUM(transaction_details.qty), 0) as sold_qty')
            ->orderBy('sold_qty', 'asc')
            ->orderBy('product_variants.stock', 'desc')
            
            ->limit(50)
            ->get();

            return [
                'valuation' => $valuation,
                'slow_moving' => $slowMovingItems,
            ];
        });


    }


}