<x-layouts.app>
    <x-slot:title>Pusat Laporan</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Card 1: Laporan Penjualan --}}
        <a href="{{ route('reports.sales') }}" class="ui-card hover:ring-2 hover:ring-teal-400 transition cursor-pointer group">
            <div class="p-6 flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-teal-50 rounded-full group-hover:bg-teal-100 transition">
                    <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Laporan Omzet</h3>
                    <p class="text-sm text-slate-500 mt-1">Lihat pendapatan, profit kotor, dan riwayat transaksi per periode.</p>
                </div>
            </div>
        </a>

        {{-- Card 2: Produk Terlaris --}}
        <a href="{{ route('reports.top-products') }}" class="ui-card hover:ring-2 hover:ring-blue-400 transition cursor-pointer group">
            <div class="p-6 flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-blue-50 rounded-full group-hover:bg-blue-100 transition">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Produk Terlaris</h3>
                    <p class="text-sm text-slate-500 mt-1">Analisa performa produk dan item yang paling sering dibeli.</p>
                </div>
            </div>
        </a>

        {{-- Card 3: Stok Menipis (Opsional / Future) --}}
        <div class="ui-card opacity-75 grayscale cursor-not-allowed">
            <div class="p-6 flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-rose-50 rounded-full">
                    <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Analisa Stok (Segera)</h3>
                    <p class="text-sm text-slate-500 mt-1">Prediksi kapan stok akan habis berdasarkan tren penjualan.</p>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>