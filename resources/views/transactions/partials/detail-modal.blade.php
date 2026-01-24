<div 
    x-show="detailModalOpen" 
    style="display: none;"
    class="ui-modal-backdrop"
    x-transition.opacity
>
    <div 
        class="ui-modal"
        @click.away="closeDetail()"
        x-transition.scale
    >
        {{-- Header --}}
        <div class="ui-modal__header">
            <h3 class="ui-modal__title">Detail Transaksi</h3>
            <button @click="closeDetail()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        {{-- Body --}}
        <div class="ui-modal__body relative min-h-[200px]">
            
            {{-- Loading Spinner (Saat fetch detail) --}}
            <div x-show="isLoadingDetail" class="absolute inset-0 flex items-center justify-center bg-white z-10">
                <svg class="animate-spin h-8 w-8 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>

            {{-- Content Struk --}}
            <template x-if="trx">
                <div class="space-y-4">
                    {{-- Info Invoice --}}
                    <div class="text-center pb-4 border-b border-dashed border-slate-200">
                        <div class="font-bold text-lg text-slate-800" x-text="trx.invoice_no"></div>
                        <div class="text-sm text-slate-500" x-text="trx.date_fmt"></div>
                        <div class="text-xs text-slate-400 mt-1">Kasir: <span x-text="trx.cashier_name"></span></div>
                    </div>

                    {{-- List Barang --}}
                    <div class="space-y-3">
                        <template x-for="item in trx.items" :key="item.product_name">
                            <div class="flex justify-between text-sm group">
                                <div>
                                    <div class="font-medium text-slate-700" x-text="item.product_name"></div>
                                    <div class="text-xs text-slate-400">
                                        <span x-text="item.qty"></span> x <span x-text="item.price_fmt"></span>
                                    </div>
                                </div>
                                <div class="font-medium text-slate-900" x-text="item.subtotal_fmt"></div>
                            </div>
                        </template>
                    </div>

                    {{-- Summary Total --}}
                    <div class="pt-4 border-t border-dashed border-slate-200 space-y-1">
                        <div class="flex justify-between text-lg font-bold text-slate-900">
                            <span>TOTAL</span>
                            <span x-text="trx.grand_total_fmt"></span>
                        </div>
                        <div class="flex justify-between text-sm text-slate-500">
                            <span>Bayar (<span x-text="trx.payment_method"></span>)</span>
                            <span x-text="trx.pay_amount_fmt"></span>
                        </div>
                        <div class="flex justify-between text-sm text-slate-500">
                            <span>Kembali</span>
                            <span x-text="trx.change_amount_fmt"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Footer --}}
        <div class="ui-modal__footer bg-slate-50">
            <button @click="printStruk()" class="ui-btn ui-btn-primary w-full flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2-4h6a2 2 0 012 2v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6a2 2 0 012-2zm9-2a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                Cetak Struk
            </button>
        </div>
    </div>
</div>