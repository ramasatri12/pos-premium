<x-layouts.app title="Manajemen Produk">

    <div x-data="productForm" class="space-y-6">

        <div
            x-data="datatable({
                url: '{{ route('products.index') }}',
                columns: [
                    { key: 'sku', label: 'SKU' },
                    { key: 'name', label: 'Nama Produk' },
                    { key: 'category_name', label: 'Kategori' },
                    { key: 'total_stock', label: 'Total Stok' },
                    { key: 'price_range', label: 'Harga' },
                    { key: 'action', label: 'Aksi' }
                ]
            })"
        >
            {{-- Toolbar --}}
            <div class="ui-card">
                <div class="ui-card__body flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- Search --}}
                    <input
                        x-model.debounce.500ms="search"
                        type="text"
                        placeholder="Cari Produk / SKU..."
                        class="w-full md:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm
                               focus:ring-teal-200 focus:border-teal-400 transition"
                    >

                    {{-- Action --}}
                    <button
                        @click="$dispatch('open-product-modal', { detail: null })"
                        class="ui-btn-primary"
                    >
                        Tambah Produk
                    </button>

                </div>
            </div>

            {{-- Table --}}
            <div class="ui-card mt-6">

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <template x-for="col in config.columns" :key="col.key">
                                    <th x-text="col.label"></th>
                                </template>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="row in items" :key="row.id">
                                <tr>

                                    {{-- SKU --}}
                                    <td x-text="row.sku || '-'"></td>

                                    {{-- Nama Produk --}}
                                    <td class="font-medium text-slate-900">
                                        <div class="flex items-center gap-2">
                                            <template x-if="row.image_url">
                                                <img
                                                    :src="row.image_url"
                                                    class="h-8 w-8 rounded-lg object-cover"
                                                >
                                            </template>

                                            <span x-text="row.name"></span>

                                            <span
                                                x-show="row.has_variant"
                                                class="ui-badge-info"
                                            >
                                                Varian
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="text-slate-500" x-text="row.category_name"></td>

                                    {{-- Stok --}}
                                    <td class="text-slate-500" x-text="row.stats.total_stock"></td>

                                    {{-- Harga --}}
                                    <td class="text-slate-500" x-text="row.stats.price_formatted"></td>

                                    {{-- Aksi --}}
                                    <td class="text-right space-x-3 whitespace-nowrap">

                                        <button
                                            @click="$dispatch('open-product-modal', { detail: row })"
                                            class="text-teal-600 hover:text-teal-800 font-medium"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            @click="confirmDelete(row.id)"
                                            class="text-rose-600 hover:text-rose-800 font-medium"
                                        >
                                            Hapus
                                        </button>

                                        <button
                                            @click="$dispatch('open-adjustment-modal', row)"
                                            class="inline-flex items-center text-amber-600 hover:text-amber-800"
                                            title="Stok Opname"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M9 5H7a2 2 0 00-2 2v12
                                                         a2 2 0 002 2h10
                                                         a2 2 0 002-2V7
                                                         a2 2 0 00-2-2h-2
                                                         M9 5a2 2 0 002 2h2
                                                         a2 2 0 002-2
                                                         M9 5a2 2 0 012-2h2
                                                         a2 2 0 012 2
                                                         m-3 7h3
                                                         m-3 4h3
                                                         m-6-4h.01
                                                         M9 16h.01"/>
                                            </svg>
                                        </button>

                                    </td>
                                </tr>
                            </template>

                            {{-- Empty State --}}
                            <tr x-show="items.length === 0 && !isLoading">
                                <td colspan="6" class="ui-empty">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Load More --}}
                <div
                    x-show="hasMorePages || isLoading"
                    class="p-4 border-t border-slate-100 bg-slate-50 text-center"
                >
                    <button
                        @click="loadMore()"
                        :disabled="isLoading"
                        class="ui-btn-secondary w-full justify-center"
                    >
                        <span x-show="!isLoading">Muat Lebih Banyak</span>
                        <span x-show="isLoading">Memuat data...</span>
                    </button>
                </div>

            </div>
        </div>
        {{-- Modals --}}
        @include('products.partials.form-modal')
        @include('products.partials.adjustment-modal')
        <x-products.delete-modal />
    </div>
</x-layouts.app>
