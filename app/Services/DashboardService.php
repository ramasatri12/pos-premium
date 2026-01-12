<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\ProductVariant;
use Carbon\Carbon;

class DashboardService {

    public function getTodayStats() 
    {
        $today = Carbon::today();

        return [
            'omzet' => Transaction::whereDate('created_at', $today)->sum('total_amount'),
            'count' => Transaction::whereDate('created_at', $today)->count(),
        ];
    }

    public function getLowStockItems($limit = 5)
    {
        return ProductVariant::with('product')
            ->where('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->take($limit)
            ->get();
    }

    public function getRecentTransactions($limit = 5)
    {
        return Transaction::with('cashier')
            ->latest()
            ->take($limit)
            ->get();
    }

}

