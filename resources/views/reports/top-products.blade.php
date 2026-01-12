<x-layouts.app>
    <x-slot:title>Produk Terlaris</x-slot>

    <div class="space-y-6">

        {{-- FILTER BAR --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <a href="{{ route('reports.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Menu
            </a>

            <form action="{{ route('reports.top-products') }}" method="GET" class="flex flex-wrap items-end gap-2 bg-white p-3 rounded-xl shadow-sm border border-slate-100">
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

        {{-- TABEL TOP PRODUCTS --}}
        <div class="ui-card">
            <div class="p-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">10 Produk Paling Laku</h3>
            </div>
            
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="w-16">Rank</th>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th class="text-center">Terjual (Qty)</th>
                            <th class="text-right">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="font-bold text-slate-500 text-center">
                                #{{ $index + 1 }}
                            </td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="font-medium text-slate-800">
                                        {{ $item->product_name }}
                                    </span>
                                    <span class="text-xs text-slate-500">
                                        {{-- Ambil nama varian dari relasi. Jika null (terhapus permanen), tampilkan '-' --}}
                                        Varian: {{ $item->productVariant->name ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-slate-500 text-sm">
                                {{ $item->product_sku }}
                            </td>
                            <td class="text-center font-bold text-teal-600 bg-teal-50 rounded-lg py-1 px-2 mx-auto w-fit">
                                {{ $item->total_qty }}
                            </td>
                            <td class="text-right font-medium text-slate-700">
                                Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="ui-empty">
                                Belum ada data penjualan pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>