<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Exports\SalesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $data = $this->reportService->getSalesReport($startDate, $endDate);

        return view('reports.sales', [
            'summary' => $data['summary'],
            'transactions' => $data['transactions'],
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function topProducts(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $items = $this->reportService->getTopProducts($startDate, $endDate);

        return view('reports.top-products', compact('items', 'startDate', 'endDate'));
    }

    public function exportSales(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $filename = 'Laporan-Penjualan-' . $startDate . '-sd-' . $endDate . '.xlsx';

        return Excel::download(new SalesExport($startDate, $endDate), $filename);
    }

    public function stockAnalysis(Request $request)
    {
        $days = (int) $request->input('days', 30);
        
        $data = $this->reportService->getStockAnalysis($days);

        return view('reports.stock-analysis', [
            'valuation'  => $data['valuation'],
            'slowMoving' => $data['slow_moving'],
            'days'       => $days
        ]);
    }
}