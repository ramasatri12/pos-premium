<x-layouts.app>
    <x-slot:title>Laporan Penjualan</x-slot>

    {{-- 1. WRAPPER UTAMA: Tambahkan x-data="transactionHistory" --}}
    {{-- Ini penting biar tombol Detail bisa manggil fungsi openDetail() --}}
    <div x-data="transactionHistory" class="space-y-6">

        {{-- HEADER & FILTER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <a href="{{ route('reports.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Menu
            </a>

            <form action="{{ route('reports.sales') }}" method="GET" class="flex flex-wrap items-end gap-2 bg-white p-3 rounded-xl shadow-sm border border-slate-100">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           class="border-slate-200 rounded-lg text-sm focus:ring-teal-500 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           class="border-slate-200 rounded-lg text-sm focus:ring-teal-500 focus:border-teal-500">
                </div>
                <button type="submit" class="ui-btn-primary px-4 py-2 self-end">
                    Filter
                </button>
            </form>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="ui-card bg-gradient-to-br from-teal-500 to-teal-600 text-white border-none">
                <div class="p-6">
                    <p class="text-teal-100 text-sm font-medium mb-1">Total Omzet</p>
                    <h3 class="text-3xl font-bold">
                        Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-teal-100 mt-2 opacity-80">
                        Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="ui-card">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Total Transaksi</p>
                        <h3 class="text-3xl font-bold text-slate-800">
                            {{ $summary['total_count'] }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">
                            Transaksi sukses (Paid)
                        </p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-full">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL TABLE --}}
        <div class="ui-card">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Rincian Transaksi</h3>
                <a href="{{ route('reports.sales.export', request()->all()) }}" 
                class="text-sm text-teal-600 font-medium hover:underline flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Excel
                </a>
            </div>
            
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>No Invoice</th>
                            <th>Waktu</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="font-medium text-slate-900">
                                #{{ $trx->invoice_no }}
                            </td>
                            <td class="text-slate-500">
                                {{ $trx->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                {{ $trx->cashier->name ?? 'Deleted User' }}
                            </td>
                            <td>
                                <span class="ui-badge ui-badge-info">{{ $trx->payment_method }}</span>
                            </td>
                            <td class="text-right font-bold text-slate-800">
                                Rp {{ number_format($trx->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                {{-- 2. GANTI TOMBOL JADI JS CALL --}}
                                <button 
                                    type="button"
                                    @click="openDetailModal({{ $trx->id }})" 
                                    class="text-teal-600 hover:text-teal-800 text-sm font-medium transition cursor-pointer"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="ui-empty">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('transactions.partials.detail-modal')

    </div>
</x-layouts.app>