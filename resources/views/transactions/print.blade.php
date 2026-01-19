<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk-{{ str_replace(['/', '\\'], '-', $transaction->invoice_no) }}</title>
    <style>
        /* Reset CSS buat Print */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', Courier, monospace; /* Font mirip mesin kasir */
            font-size: 12px;
            width: 58mm; /* Lebar kertas thermal standar 58mm */
            padding: 5px;
            color: #000;
        }
        
        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .border-bottom { border-bottom: 1px dashed #000; margin: 5px 0; }
        .mb-1 { margin-bottom: 2px; }
        
        /* Layout Item */
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #333;
        }

        /* Print Settings */
        @media print {
            @page {
                margin: 0; /* Hilangkan margin default browser */
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body> {{-- Auto Print pas loading selesai --}}

    {{-- HEADER --}}
    <div class="text-center">
        {{-- GANTI HARDCODE DENGAN HELPER --}}
        <div class="text-bold" style="font-size: 14px;">{{ settings('shop_name') }}</div>
        <div>{{ settings('shop_address') }}</div>
        <div>Telp: {{ settings('shop_phone') }}</div>
    </div>

    <div class="border-bottom"></div>

    {{-- INFO TRANSAKSI --}}
    <div>
        <div>No: {{ $transaction->invoice_no }}</div>
        <div>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->cashier->name ?? '-' }}</div>
    </div>

    <div class="border-bottom"></div>

    {{-- ITEMS --}}
    @foreach($transaction->details as $item)
        <div class="mb-1">
            <div class="item">
                <span class="text-bold">{{ $item->product_name }}</span>
            </div>
            <div class="item-details">
                <span>{{ (float)$item->qty }} x {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="border-bottom"></div>

    {{-- TOTALS --}}
    <div class="item">
        <span class="text-bold">TOTAL</span>
        <span class="text-bold">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
    </div>

    @if($transaction->payment_method === 'cash')
        <div class="item">
            <span>Tunai</span>
            <span>Rp {{ number_format($transaction->cash_amount, 0, ',', '.') }}</span>
        </div>
        <div class="item">
            <span>Kembali</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    @else
        <div class="item">
            <span>Bayar ({{ strtoupper($transaction->payment_method) }})</span>
            <span>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
        </div>
    @endif

    <div class="border-bottom"></div>

    {{-- FOOTER --}}
    <div class="text-center" style="margin-top: 10px;">
        <div>{{ settings('printer_footer') }}</div>
        {{-- <div>Barang yang sudah dibeli...</div> --}}
    </div>

</body>
</html>