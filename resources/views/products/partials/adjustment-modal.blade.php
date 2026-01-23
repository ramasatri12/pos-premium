<div
    x-data="adjustmentForm" {{-- INI HILANG TADI --}}
    @open-adjustment-modal.window="openModal($event.detail)" {{-- INI JUGA --}}
    x-show="isOpen"
    x-transition.opacity
    style="display:none;"
    class="ui-modal-backdrop"
>
    <div
        x-show="isOpen"
        x-transition.scale
        @click.away="closeModal()"
        class="ui-modal max-w-lg"
    >
        {{-- Header --}}
        <div class="ui-modal__header">
            <h3 class="ui-modal__title">
                Stok Opname / Penyesuaian
            </h3>

            <button
                @click="closeModal()"
                class="text-slate-400 hover:text-slate-600 text-xl leading-none"
                aria-label="Close"
            >
                &times;
            </button>
        </div>

        {{-- Body --}}
        <form @submit.prevent="submitAdjustment()" class="ui-modal__body space-y-5">

            {{-- Product Info Box --}}
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                <div class="bg-teal-100 text-teal-600 p-2 rounded-lg shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Produk Yang Disesuaikan</p>
                    <p class="text-sm font-bold text-slate-900 mt-0.5" x-text="productName"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5">
                {{-- Variant Selection --}}
                <div>
                    <label class="ui-label">
                        Pilih Varian <span class="text-rose-500">*</span>
                    </label>
                    <select
                        x-model="form.product_variant_id"
                        required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-teal-200 focus:border-teal-400"
                    >
                        <option value="">-- Pilih Varian --</option>
                        <template x-for="v in variants" :key="v.id">
                            <option
                                :value="v.id"
                                x-text="v.name 
                                    ? v.name + ' (Sisa Stok: ' + v.stock + ')' 
                                    : 'Default (Sisa Stok: ' + v.stock + ')'"
                            ></option>
                        </template>
                    </select>
                </div>

                {{-- Type Selection --}}
                <div>
                    <label class="ui-label">
                        Jenis Penyesuaian <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        {{-- Radio Button Custom Style --}}
                        <label class="cursor-pointer">
                            <input type="radio" x-model="form.type" value="adjustment_plus" class="peer sr-only">
                            <div class="p-3 rounded-xl border border-slate-200 text-center peer-checked:border-teal-500 peer-checked:bg-teal-50 peer-checked:text-teal-700 transition hover:bg-slate-50">
                                <span class="block text-xs font-bold uppercase mb-1 text-teal-600">TAMBAH (+)</span>
                                <span class="text-[10px] text-slate-500">Barang Masuk / Bonus</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" x-model="form.type" value="adjustment_minus" class="peer sr-only">
                            <div class="p-3 rounded-xl border border-slate-200 text-center peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 transition hover:bg-slate-50">
                                <span class="block text-xs font-bold uppercase mb-1 text-rose-600">KURANG (-)</span>
                                <span class="text-[10px] text-slate-500">Rusak / Hilang / Expired</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Qty --}}
                <div>
                    <label class="ui-label">
                        Jumlah (Qty) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="number"
                            x-model="form.amount"
                            min="0.01"
                            step="any"
                            required
                            placeholder="0"
                            class="w-full pl-3 pr-12 rounded-xl border border-slate-200 py-2.5 text-sm focus:ring-teal-200 focus:border-teal-400 font-semibold"
                        >
                        <span class="absolute right-3 top-2.5 text-sm text-slate-400 font-medium">Pcs</span>
                    </div>
                </div>

                {{-- Note --}}
                <div>
                    <label class="ui-label">
                        Catatan / Alasan <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        x-model="form.note"
                        rows="2"
                        required
                        placeholder="Contoh: Barang rusak saat display, atau Bonus dari supplier"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400"
                    ></textarea>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button
                    type="button"
                    @click="closeModal()"
                    class="ui-btn-secondary"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    :disabled="isLoading"
                    class="ui-btn-primary min-w-[120px]"
                >
                    <span x-show="!isLoading">Simpan Stok</span>
                    <span x-show="isLoading" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Menyimpan...
                    </span>
                </button>
            </div>

        </form>
    </div>
</div>