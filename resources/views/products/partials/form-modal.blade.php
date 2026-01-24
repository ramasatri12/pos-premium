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
                        <label class="ui-label">
                            Nama Produk <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            x-model="form.name"
                            required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400"
                            placeholder="Contoh: Kopi Susu Gula Aren"
                        >
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="ui-label">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select
                            x-model="form.category_id"
                            required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400"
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
                        
                        <div class="flex items-start gap-4">
                            {{-- Preview Area --}}
                            <div 
                                x-show="imagePreview" 
                                class="shrink-0 w-20 h-20 rounded-xl border border-slate-200 overflow-hidden bg-slate-50 relative"
                            >
                                <img :src="imagePreview" class="w-full h-full object-cover">
                            </div>

                            {{-- Input File --}}
                            <div class="flex-1">
                                <input
                                    id="fileInput"
                                    type="file"
                                    @change="handleFileUpload"
                                    accept="image/png, image/jpeg, image/jpg"
                                    class="block w-full text-sm text-slate-600
                                           file:mr-4 file:py-2 file:px-4
                                           file:rounded-xl file:border-0
                                           file:text-xs file:font-semibold
                                           file:bg-teal-50 file:text-teal-700
                                           hover:file:bg-teal-100 transition"
                                >
                                <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG. Max: 2MB.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="ui-label">Deskripsi</label>
                    <textarea
                        x-model="form.description"
                        rows="8"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400"
                        placeholder="Tambahkan detail produk..."
                    ></textarea>
                </div>
            </div>

            {{-- Product Type --}}
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-wrap items-center gap-4">
                <span class="ui-label mb-0">
                    Tipe Produk <span class="text-rose-500">*</span> :
                </span>

                <label class="inline-flex items-center gap-2 cursor-pointer hover:bg-white px-3 py-1.5 rounded-lg border border-transparent hover:border-slate-200 transition">
                    <input type="radio" x-model="form.has_variant" :value="false" class="text-teal-600 focus:ring-teal-500">
                    <span class="text-sm font-medium">Simple (Satuan)</span>
                </label>
                

                <label class="inline-flex items-center gap-2 cursor-pointer hover:bg-white px-3 py-1.5 rounded-lg border border-transparent hover:border-slate-200 transition">
                    <input type="radio" x-model="form.has_variant" :value="true" class="text-teal-600 focus:ring-teal-500">
                    <span class="text-sm font-medium">Varian (Ukuran/Warna)</span>
                </label>
            </div>

            {{-- Variant Table --}}
            <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <table class="ui-table">
                    <thead class="bg-slate-50">
                        <tr>
                            <template x-if="form.has_variant">
                                <th class="w-1/4">Nama Varian <span class="text-rose-500">*</span></th>
                            </template>
                            <th>Modal (HPP) <span class="text-rose-500">*</span></th>
                            <th>Harga Jual <span class="text-rose-500">*</span></th>
                            
                            {{-- Logic Header Stok: Tampilkan bintang hanya jika Create Mode --}}
                            <th>
                                Stok
                                <template x-if="!isEdit">
                                    <span class="text-rose-500">*</span>
                                </template>
                            </th>
                            
                            <th>SKU</th>
                            <template x-if="form.has_variant">
                                <th class="text-center w-10">#</th>
                            </template>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        <template x-for="(variant, index) in variants" :key="index">
                            <tr class="hover:bg-slate-50/50">
                                {{-- Nama Varian --}}
                                <template x-if="form.has_variant">
                                    <td class="align-top">
                                        <input
                                            type="text"
                                            x-model="variant.name"
                                            placeholder="Ex: Large"
                                            required
                                            class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm focus:border-teal-400 focus:ring-teal-200"
                                        >
                                    </td>
                                </template>

                                {{-- Modal --}}
                                <td class="align-top">
                                    <div class="relative">
                                        <span class="absolute left-2.5 top-2 text-xs text-slate-400">Rp</span>
                                        <input
                                            type="number"
                                            x-model="variant.cost_price"
                                            required
                                            class="w-full pl-8 rounded-lg border border-slate-200 px-2.5 py-2 text-sm focus:border-teal-400 focus:ring-teal-200"
                                        >
                                    </div>
                                </td>

                                {{-- Harga Jual --}}
                                <td class="align-top">
                                    <div class="relative">
                                        <span class="absolute left-2.5 top-2 text-xs text-slate-400">Rp</span>
                                        <input
                                            type="number"
                                            x-model="variant.price"
                                            required
                                            class="w-full pl-8 rounded-lg border border-slate-200 px-2.5 py-2 text-sm focus:border-teal-400 focus:ring-teal-200"
                                        >
                                    </div>
                                </td>

                                {{-- Stok --}}
                                <td class="align-top">
                                    <input
                                        type="number"
                                        x-model="variant.stock"
                                        required
                                        :disabled="isEdit && variant.id" 
                                        :class="{'bg-slate-100 text-slate-500 cursor-not-allowed': isEdit && variant.id}"
                                        class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm focus:border-teal-400 focus:ring-teal-200"
                                    >
                                    <template x-if="isEdit && variant.id">
                                        <p class="text-[10px] text-slate-400 mt-1 leading-tight">
                                            Edit stok via Opname
                                        </p>
                                    </template>
                                </td>

                                {{-- SKU --}}
                                <td class="align-top">
                                    <input
                                        type="text"
                                        x-model="variant.sku"
                                        placeholder="Auto"
                                        class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm bg-slate-50 text-slate-600 focus:bg-white focus:border-teal-400 focus:ring-teal-200"
                                    >
                                </td>

                                {{-- Hapus Row --}}
                                <template x-if="form.has_variant">
                                    <td class="text-center align-middle">
                                        <button
                                            type="button"
                                            @click="removeVariant(index)"
                                            class="p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                            title="Hapus Varian"
                                        >
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>

                {{-- Add Variant Button --}}
                <template x-if="form.has_variant">
                    <button
                        type="button"
                        @click="addVariant()"
                        class="w-full py-3 bg-slate-50 hover:bg-slate-100 border-t border-slate-200 text-sm font-medium text-teal-600 transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Varian Baru
                    </button>
                </template>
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
                    <span x-show="!isLoading">Simpan Produk</span>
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