<div 
    x-show="modalVariantOpen" 
    style="display: none;"
    class="ui-modal-backdrop"
    x-transition.opacity
>
    <div 
        class="ui-modal"
        @click.away="closeVariantModal()"
        x-transition.scale
    >
        {{-- Header --}}
        <div class="ui-modal__header">
            <div>
                <h3 class="ui-modal__title">Pilih Varian</h3>
                <p class="text-sm text-slate-500" x-text="tempProduct?.name"></p>
            </div>
            <button @click="closeVariantModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        {{-- Body --}}
        <div class="ui-modal__body">
            
            {{-- Pilihan Varian (Grid Button) --}}
            <div class="grid grid-cols-2 gap-3 mb-6">
                <template x-for="variant in tempProduct?.raw_variants" :key="variant.id">
                    <button 
                        @click="selectedVariantId = variant.id"
                        :disabled="variant.stock <= 0"
                        class="relative px-4 py-3 rounded-xl border text-left transition-all duration-200"
                        :class="selectedVariantId === variant.id 
                            ? 'border-teal-500 ring-1 ring-teal-500 bg-teal-50/50' 
                            : 'border-slate-200 hover:border-teal-300 bg-white disabled:bg-slate-50 disabled:opacity-60'"
                    >
                        {{-- Nama Varian --}}
                        <div class="font-semibold text-slate-800" x-text="variant.name"></div>
                        
                        {{-- Harga & Stok --}}
                        <div class="flex justify-between items-end mt-1">
                            <span class="text-sm font-medium text-teal-600" x-text="formatRupiah(variant.price)"></span>
                            <span class="text-xs text-slate-400" x-text="'Stok: ' + variant.stock"></span>
                        </div>

                        {{-- Indikator Habis --}}
                        <div x-show="variant.stock <= 0" class="absolute inset-0 flex items-center justify-center bg-white/60 backdrop-blur-[1px] rounded-xl">
                            <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded">Habis</span>
                        </div>
                    </button>
                </template>
            </div>

            {{-- Summary Selection --}}
            <div class="bg-slate-50 p-3 rounded-xl flex justify-between items-center" x-show="selectedVariantId">
                <div class="text-sm text-slate-600">Terpilih:</div>
                <div class="font-bold text-slate-900" x-text="getSelectedVariant()?.name"></div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="ui-modal__footer">
            <button @click="closeVariantModal()" class="ui-btn ui-btn-secondary">Batal</button>
            <button 
                @click="confirmVariantSelection()" 
                :disabled="!selectedVariantId"
                class="ui-btn ui-btn-primary"
            >
                Masuk Keranjang
            </button>
        </div>
    </div>
</div>