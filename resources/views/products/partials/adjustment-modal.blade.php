<div
    x-data="adjustmentForm"
    @open-adjustment-modal.window="openModal($event.detail)"
    x-show="isOpen"
    x-transition.opacity
    style="display:none;"
    class="ui-modal-backdrop"
>

    <div
        x-show="isOpen"
        x-transition.scale
        @click.away="closeModal()"
        class="ui-modal max-w-md"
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
        <form @submit.prevent="submitAdjustment()" class="ui-modal__body space-y-4">

            {{-- Product Info --}}
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                Produk:
                <span class="font-semibold text-slate-900" x-text="productName"></span>
            </div>

            {{-- Variant --}}
            <div>
                <label class="ui-label">Pilih Varian</label>
                <select
                    x-model="form.product_variant_id"
                    required
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                           focus:ring-teal-200 focus:border-teal-400"
                >
                    <option value="">-- Pilih Varian --</option>
                    <template x-for="v in variants" :key="v.id">
                        <option
                            :value="v.id"
                            x-text="v.name
                                ? v.name + ' (Stok: ' + v.stock + ')'
                                : 'Default (Stok: ' + v.stock + ')'"
                        ></option>
                    </template>
                </select>
            </div>

            {{-- Type --}}
            <div>
                <label class="ui-label">Jenis Penyesuaian</label>
                <select
                    x-model="form.type"
                    required
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                           focus:ring-teal-200 focus:border-teal-400"
                >
                    <option value="adjustment_plus">
                        Penambahan (Barang Masuk / Bonus)
                    </option>
                    <option value="adjustment_minus">
                        Pengurangan (Rusak / Hilang / Expired)
                    </option>
                </select>
            </div>

            {{-- Qty --}}
            <div>
                <label class="ui-label">Jumlah (Qty)</label>
                <input
                    type="number"
                    x-model="form.amount"
                    min="1"
                    step="any"
                    required
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                           focus:ring-teal-200 focus:border-teal-400"
                >
            </div>

            {{-- Note --}}
            <div>
                <label class="ui-label">Catatan / Alasan</label>
                <textarea
                    x-model="form.note"
                    rows="2"
                    required
                    placeholder="Contoh: Barang rusak saat display"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                           focus:ring-teal-200 focus:border-teal-400"
                ></textarea>
            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 pt-4">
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
                    class="ui-btn-primary"
                >
                    <span x-show="!isLoading">Simpan</span>
                    <span x-show="isLoading">Menyimpan...</span>
                </button>
            </div>

        </form>

    </div>
</div>
