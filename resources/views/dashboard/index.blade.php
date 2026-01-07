<x-layouts.app>
    <x-slot:title>Ringkasan Toko</x-slot>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        {{-- Total Penjualan --}}
        <div class="ui-card">
            <div class="ui-card__body flex items-center justify-between">
                <div>
                    <p class="ui-muted mb-1">Total Penjualan</p>
                    <h3 class="ui-kpi">Rp 0</h3>
                </div>
                <div class="p-3 rounded-xl bg-teal-50 text-teal-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2
                                 3 .895 3 2-1.343 2-3 2
                                 m0-8c1.11 0 2.08.402 2.599 1
                                 M12 8V7m0 1v8m0 0v1
                                 m0-1c-1.11 0-2.08-.402-2.599-1
                                 M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Transaksi Hari Ini --}}
        <div class="ui-card">
            <div class="ui-card__body flex items-center justify-between">
                <div>
                    <p class="ui-muted mb-1">Transaksi Hari Ini</p>
                    <h3 class="ui-kpi">0</h3>
                </div>
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12
                                 a2 2 0 002 2h10a2 2 0 002-2V7
                                 a2 2 0 00-2-2h-2
                                 M9 5a2 2 0 002 2h2
                                 a2 2 0 002-2
                                 M9 5a2 2 0 012-2h2
                                 a2 2 0 012 2
                                 m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Menipis --}}
        <div class="ui-card">
            <div class="ui-card__body flex items-center justify-between">
                <div>
                    <p class="ui-muted mb-1">Stok Menipis</p>
                    <h3 class="ui-kpi text-rose-600">0</h3>
                </div>
                <div class="p-3 rounded-xl bg-rose-50 text-rose-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01
                                 m-6.938 4h13.856
                                 c1.54 0 2.502-1.667 1.732-3
                                 L13.732 4
                                 c-.77-1.333-2.694-1.333-3.464 0
                                 L3.34 16
                                 c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="ui-card">
            <div class="ui-card__body flex items-center justify-between">
                <div>
                    <p class="ui-muted mb-1">Total Produk</p>
                    <h3 class="ui-kpi">0</h3>
                </div>
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4
                                 m16 0l-8 4
                                 m8-4v10l-8 4
                                 m0-10L4 7
                                 m8 4v10
                                 M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Welcome Card --}}
    <div class="ui-card">
        <div class="ui-card__body">
            <h3 class="ui-h3">
                Selamat Datang, {{ Auth::user()->name }} 👋
            </h3>
            <p class="ui-muted mt-2">
                Sistem siap digunakan. Mulai dengan mengatur Kategori dan Produk sebagai master data.
            </p>

            <div class="mt-6">
                <button class="ui-btn-primary">
                    Tambah Produk Baru
                </button>
            </div>
        </div>
    </div>

</x-layouts.app>
