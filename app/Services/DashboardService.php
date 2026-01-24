<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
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

    public function getWeeklyChartData()
    {
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->put(Carbon::now()->subDays($i)->format('Y-m-d'), 0);
        }

        $sales = Transaction::where('status', 'paid')
        ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
        ->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(grand_total) as total')
        )
        ->groupBy('date')
        ->get()
        ->pluck('total', 'date');

        $chartData = $dates->merge($sales);

        return [
            'labels' => $chartData->keys()->map(fn($date) => Carbon::parse($date)->format('d M'))->toArray(),
            'values' => $chartData->values()->toArray(),
        ];


    }

}

