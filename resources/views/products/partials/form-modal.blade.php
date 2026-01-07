<div
    x-show="isOpen"
    x-transition.opacity
    class="ui-modal-backdrop"
    style="display:none;"
>

    <div
        x-show="isOpen"
        x-transition.scale
        @click.away="closeModal()"
        class="ui-modal max-w-4xl"
    >

        {{-- Header --}}
        <div class="ui-modal__header">
            <h3 class="ui-modal__title"
                x-text="isEdit ? 'Edit Produk' : 'Tambah Produk Baru'">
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
        <form @submit.prevent="submitForm()" class="ui-modal__body space-y-6">

            {{-- Basic Info --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="space-y-4">
                    {{-- Nama --}}
                    <div>
                        <label class="ui-label">Nama Produk</label>
                        <input
                            type="text"
                            x-model="form.name"
                            required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                   focus:ring-teal-200 focus:border-teal-400"
                        >
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="ui-label">Kategori</label>
                        <select
                            x-model="form.category_id"
                            required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                   focus:ring-teal-200 focus:border-teal-400"
                        >
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Gambar --}}
                    <div>
                        <label class="ui-label">Gambar (Opsional)</label>
                        <input
                            type="file"
                            @change="handleFileUpload"
                            class="block w-full text-sm text-slate-600
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-xl file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-teal-50 file:text-teal-700
                                   hover:file:bg-teal-100 transition"
                        >
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="ui-label">Deskripsi</label>
                    <textarea
                        x-model="form.description"
                        rows="4"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                               focus:ring-teal-200 focus:border-teal-400"
                    ></textarea>
                </div>
            </div>

            {{-- Product Type --}}
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-wrap items-center gap-4">
                <span class="ui-label">Tipe Produk:</span>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        type="radio"
                        x-model="form.has_variant"
                        :value="false"
                        class="text-teal-600"
                    >
                    <span class="text-sm">Simple</span>
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        type="radio"
                        x-model="form.has_variant"
                        :value="true"
                        class="text-teal-600"
                    >
                    <span class="text-sm">Varian</span>
                </label>
            </div>

            {{-- Variant Table --}}
            <div class="border border-slate-200 rounded-2xl overflow-hidden">

                <table class="ui-table">
                    <thead>
                        <tr>
                            <template x-if="form.has_variant">
                                <th>Nama Varian</th>
                            </template>
                            <th>Modal (HPP)</th>
                            <th>Harga Jual</th>
                            <th>Stok Awal</th>
                            <th>SKU</th>
                            <template x-if="form.has_variant">
                                <th class="text-center">Hapus</th>
                            </template>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="(variant, index) in variants" :key="index">
                            <tr>
                                <template x-if="form.has_variant">
                                    <td>
                                        <input
                                            type="text"
                                            x-model="variant.name"
                                            placeholder="Ex: Large"
                                            required
                                            class="w-full rounded-lg border border-slate-200 px-2 py-1.5 text-sm"
                                        >
                                    </td>
                                </template>

                                <td>
                                    <input
                                        type="number"
                                        x-model="variant.cost_price"
                                        required
                                        class="w-full rounded-lg border border-slate-200 px-2 py-1.5 text-sm"
                                    >
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        x-model="variant.price"
                                        required
                                        class="w-full rounded-lg border border-slate-200 px-2 py-1.5 text-sm"
                                    >
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        x-model="variant.stock"
                                        required
                                        :disabled="isEdit"
                                        :title="isEdit ? 'Stok hanya bisa diubah lewat menu Stok Opname' : ''"
                                        class="w-full rounded-lg border border-slate-200 px-2 py-1.5 text-sm
                                               disabled:bg-slate-100 disabled:text-slate-500"
                                    >
                                </td>

                                <td>
                                    <input
                                        type="text"
                                        x-model="variant.sku"
                                        placeholder="Auto"
                                        class="w-full rounded-lg border border-slate-200 px-2 py-1.5 text-sm bg-slate-50"
                                    >
                                </td>

                                <template x-if="form.has_variant">
                                    <td class="text-center">
                                        <button
                                            type="button"
                                            @click="removeVariant(index)"
                                            class="text-rose-600 hover:text-rose-800"
                                        >
                                            &times;
                                        </button>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>

                {{-- Add Variant --}}
                <template x-if="form.has_variant">
                    <div
                        @click="addVariant()"
                        class="px-4 py-3 text-center bg-slate-50 border-t border-slate-200
                               cursor-pointer hover:bg-slate-100"
                    >
                        <span class="text-sm font-medium text-teal-600">
                            + Tambah Varian Baru
                        </span>
                    </div>
                </template>
            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 pt-2">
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
                    <span x-show="!isLoading">Simpan Data</span>
                    <span x-show="isLoading">Menyimpan...</span>
                </button>
            </div>

        </form>

    </div>
</div>
