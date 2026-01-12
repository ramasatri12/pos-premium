<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate)->startOfDay();
        $this->endDate   = Carbon::parse($endDate)->endOfDay();
    }

    public function query()
    {
        // Query sama dengan ReportService tapi tanpa limit/paging
        return Transaction::query()
            ->with('cashier')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'No Invoice',
            'Tanggal & Waktu',
            'Kasir',
            'Total Belanja',
            'Bayar Tunai',
            'Kembalian',
            'Metode Pembayaran',
        ];
    }

    // Mapping data per baris
    public function map($transaction): array
    {
        return [
            $transaction->invoice_no,
            $transaction->created_at->format('d/m/Y H:i'),
            $transaction->cashier->name ?? 'Unknown',
            $transaction->grand_total,
            $transaction->cash_amount,
            $transaction->change_amount,
            ucfirst($transaction->payment_method),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}