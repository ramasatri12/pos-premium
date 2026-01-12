<x-layouts.app title="Riwayat Transaksi">

    {{-- PARENT SCOPE: Menangani Modal Detail --}}
    <div x-data="transactionHistory" class="space-y-6">

        {{-- CHILD SCOPE: Menangani Datatable --}}
        <div x-data="datatable({
                url: '{{ route('transactions.index') }}',
                columns: [
                    { key: 'invoice_no', label: 'No. Invoice' },
                    { key: 'date_fmt', label: 'Waktu' },
                    { key: 'cashier_name', label: 'Kasir' },
                    { key: 'grand_total_fmt', label: 'Total' },
                    { key: 'payment_method', label: 'Metode' },
                    { key: 'status', label: 'Status' },
                    { key: 'action', label: '' }
                ]
            })"
        >
            {{-- Toolbar (Search) --}}
            <div class="ui-card">
                <div class="ui-card__body">
                    <input
                        x-model.debounce.500ms="search"
                        type="text"
                        placeholder="Cari No Invoice / Nama Kasir..."
                        class="w-full md:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400 transition"
                    >
                </div>
            </div>

            {{-- Table Container --}}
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
                                    {{-- Kolom Data --}}
                                    <td class="font-medium text-slate-900" x-text="row.invoice_no"></td>
                                    <td class="text-slate-500" x-text="row.date_fmt"></td>
                                    <td class="text-slate-700" x-text="row.cashier_name"></td>
                                    <td class="font-bold text-slate-900" x-text="row.grand_total_fmt"></td>
                                    <td>
                                        <span class="ui-badge ui-badge-info" x-text="row.payment_method"></span>
                                    </td>
                                    <td>
                                        <span 
                                            class="ui-badge"
                                            :class="row.status === 'paid' ? 'ui-badge-success' : 'ui-badge-danger'"
                                            x-text="row.status === 'paid' ? 'Lunas' : row.status"
                                        ></span>
                                    </td>
                                    
                                    {{-- Kolom Aksi --}}
                                    <td class="text-right">
                                        {{-- Trigger Event ke Parent --}}
                                        <button 
                                            @click="$dispatch('open-transaction-detail', { id: row.id })" 
                                            class="text-teal-600 hover:text-teal-800 font-medium text-sm"
                                        >
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            {{-- Empty State --}}
                            <tr x-show="items.length === 0 && !isLoading" style="display: none;">
                                <td colspan="7" class="ui-empty">Belum ada transaksi ditemukan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- LOAD MORE BUTTON (Sesuai Logic datatable.js) --}}
                <div 
                    x-show="hasMorePages || isLoading" 
                    class="p-4 border-t border-slate-100 bg-slate-50 text-center"
                    style="display: none;" 
                >
                    <button 
                        @click="loadMore()" 
                        :disabled="isLoading"
                        class="ui-btn-secondary w-full justify-center py-2"
                    >
                        <span x-show="!isLoading">Muat Lebih Banyak</span>
                        <span x-show="isLoading" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Memuat data...
                        </span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Include Modal Partial --}}
        @include('transactions.partials.detail-modal')

    </div>

</x-layouts.app>