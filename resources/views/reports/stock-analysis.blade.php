<x-layouts.app>
    <x-slot:title>Analisa Stok & Aset</x-slot>

    <div class="space-y-6">

        {{-- HEADER & FILTER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('reports.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition font-medium text-sm">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Menu
            </a>

            <form action="{{ route('reports.stock-analysis') }}" method="GET" class="flex items-center gap-3 bg-white p-2 rounded-lg border border-slate-200 shadow-sm">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Analisa:</label>
                <select name="days" onchange="this.form.submit()" class="border-none text-sm focus:ring-0 text-slate-700 font-medium cursor-pointer py-1">
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="60" {{ $days == 60 ? 'selected' : '' }}>60 Hari Terakhir</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>90 Hari Terakhir</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="ui-card bg-slate-800 text-white border-none md:col-span-2 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-teal-500 rounded-full opacity-20 blur-xl"></div>
                
                <div class="p-8 relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 bg-slate-700/50 backdrop-blur rounded-lg border border-slate-600">
                            <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-slate-300 font-medium text-sm uppercase tracking-wider">Total Aset (Harga Modal)</h3>
                            <p class="text-xs text-slate-500">Nilai uang yang tertahan di gudang saat ini</p>
                        </div>
                    </div>
                    
                    <div class="text-4xl md:text-5xl font-bold tracking-tight text-white mb-2">
                        Rp {{ number_format($valuation->total_asset_value ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- Card Sekunder: Estimasi & Fisik --}}
            <div class="ui-card flex flex-col justify-center p-6 space-y-6">
                
                {{-- Estimasi Revenue --}}
                <div>
                    <h3 class="text-slate-500 font-medium text-xs uppercase tracking-wider mb-1">Potensi Omzet (Estimasi)</h3>
                    <div class="text-2xl font-bold text-slate-800">
                        Rp {{ number_format($valuation->potential_revenue ?? 0, 0, ',', '.') }}
                    </div>
                    {{-- Badge Profit --}}
                    <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-teal-50 text-teal-700">
                        Potensi Profit: +Rp {{ number_format(($valuation->potential_revenue ?? 0) - ($valuation->total_asset_value ?? 0), 0, ',', '.') }}
                    </div>
                </div>
                
                <div class="border-t border-slate-100 w-full"></div>

                {{-- Total Fisik Item --}}
                <div>
                    <h3 class="text-slate-500 font-medium text-xs uppercase tracking-wider mb-1">Total Fisik Barang</h3>
                    <div class="text-2xl font-bold text-slate-800 flex items-baseline gap-1">
                        {{ number_format($valuation->total_items ?? 0, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-400">Pcs</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- SECTION 2: TABEL SLOW MOVING --}}
        <div class="ui-card">
            <div class="ui-card__header border-b border-slate-100 p-5 bg-rose-50/30 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h3 class="font-bold text-rose-700 text-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Barang Slow Moving
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Daftar barang dengan stok menumpuk tapi penjualan rendah dalam {{ $days }} hari terakhir.
                    </p>
                </div>
            </div>
            
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th class="pl-6 w-12">Rank</th>
                            <th>Produk / Varian</th>
                            <th>SKU</th>
                            <th class="text-center bg-rose-50/50">Stok Gudang</th>
                            <th class="text-center">Terjual ({{ $days }} Hari)</th>
                            <th class="text-right pr-6">Nilai Aset Tertahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($slowMoving as $index => $item)
                        <tr class="hover:bg-slate-50 transition duration-150">
                            <td class="pl-6 font-medium text-slate-400 text-center">#{{ $index + 1 }}</td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-700">
                                        {{-- Relasi Product sudah di-eager load di Service --}}
                                        {{ $item->product->name ?? 'Unknown Product' }}
                                    </span>
                                    @if($item->name && $item->name !== 'Default')
                                    <span class="text-xs text-slate-500">
                                        Varian: {{ $item->name }}
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-slate-500 text-sm font-mono">{{ $item->sku }}</td>
                            
                            {{-- Stok Gudang (Highlight) --}}
                            <td class="text-center bg-rose-50/30">
                                <span class="font-bold text-rose-600 bg-white border border-rose-100 px-2 py-1 rounded shadow-sm">
                                    {{ (float) $item->stock }}
                                </span>
                            </td>

                            {{-- Terjual --}}
                            <td class="text-center text-slate-500 font-medium">
                                {{ (float) $item->sold_qty }}
                            </td>

                            {{-- Nilai Aset --}}
                            <td class="text-right pr-6 font-medium text-slate-700">
                                Rp {{ number_format($item->stock * $item->cost_price, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="ui-empty py-12">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-slate-500 font-medium">Performa Stok Sangat Baik!</span>
                                    <span class="text-slate-400 text-sm">Tidak ada barang menumpuk dalam {{ $days }} hari terakhir.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-slate-100 bg-slate-50 text-center">
                <p class="text-xs text-slate-400 italic">
                    * Data di-cache selama 6 jam untuk performa. Jika baru ada transaksi, mungkin belum terupdate real-time.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>