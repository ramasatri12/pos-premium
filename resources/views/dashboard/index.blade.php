<x-layouts.app title="Dashboard Overview">

    <div class="space-y-6">

        {{-- ROW 1: KPI CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Card Omzet --}}
            <div class="ui-card bg-gradient-to-br from-teal-500 to-teal-600 border-none text-white">
                <div class="ui-card__body">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-teal-100 font-medium text-sm">Omzet Hari Ini</h3>
                        <svg class="w-8 h-8 text-teal-200 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-3xl font-bold tracking-tight">
                        Rp {{ number_format($todayStats['omzet'], 0, ',', '.') }}
                    </div>
                    <div class="mt-2 text-xs text-teal-100">
                        Total penjualan kotor hari ini
                    </div>
                </div>
            </div>

            {{-- Card Jumlah Transaksi --}}
            <div class="ui-card">
                <div class="ui-card__body">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="ui-card__subtitle">Transaksi Hari Ini</h3>
                        <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                    </div>
                    <div class="ui-kpi">
                        {{ $todayStats['count'] }}
                    </div>
                    <div class="mt-2 text-xs text-slate-400">
                        Pelanggan yang berbelanja
                    </div>
                </div>
            </div>

        </div>

        {{-- ROW 1.5: CHART SECTION --}}
        <div class="ui-card">
            <div class="ui-card__header">
                <h3 class="ui-card__title">Tren Omzet (7 Hari Terakhir)</h3>
            </div>
            <div class="ui-card__body">
                {{-- Panggil Module dashboardChart dan pass data dari controller --}}
                <div x-data="dashboardChart(@js($chartData))" class="w-full h-80">
                    {{-- Target Render Chart --}}
                    <div x-ref="chartEl"></div>
                </div>
            </div>
        </div>

        {{-- ROW 2: TABLES --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            {{-- Stok Menipis --}}
            <div class="ui-card">
                <div class="ui-card__header">
                    <h3 class="ui-card__title text-rose-600 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Stok Menipis
                    </h3>
                </div>
                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="pl-5">Produk</th>
                                <th>Varian</th>
                                <th class="text-center">Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStocks as $variant)
                                <tr>
                                    <td class="pl-5 font-medium text-slate-700">{{ $variant->product->name }}</td>
                                    <td class="text-slate-500 text-xs">{{ $variant->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="ui-badge ui-badge-danger">
                                            {{ $variant->stock }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-sm text-slate-400">
                                        Aman! Tidak ada stok kritis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Transaksi Terakhir --}}
            <div class="ui-card">
                <div class="ui-card__header flex justify-between items-center">
                    <h3 class="ui-card__title">Transaksi Terakhir</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm text-teal-600 hover:text-teal-800">Lihat Semua</a>
                </div>
                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th class="pl-5">Invoice</th>
                                <th>Total</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $trx)
                                <tr>
                                    <td class="pl-5 font-medium text-slate-700 text-xs">{{ $trx->invoice_no }}</td>
                                    <td class="font-bold text-slate-900 text-xs">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                                    <td class="text-slate-500 text-xs">{{ $trx->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="ui-empty">Belum ada transaksi hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>

