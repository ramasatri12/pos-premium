<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = [
            'todayStats' => $this->dashboardService->getTodayStats(),
            'lowStocks' => $this->dashboardService->getLowStockItems(),
            'recentTransactions' => $this->dashboardService->getRecentTransactions(),
            'chartData' => $this->dashboardService->getWeeklyChartData(),
        ];

        return view('dashboard.index', $data);
    }
}
