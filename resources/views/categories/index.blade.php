<x-layouts.app>
    <x-slot:title>Kelola Kategori</x-slot>

    <div x-data="categoryForm" class="space-y-6">

        <div x-data="datatable('{{ route('categories.index') }}')">

            {{-- Toolbar --}}
            <div class="ui-card">
                <div class="ui-card__body flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- Search --}}
                    <div class="relative w-full md:w-64">
                        <input
                            x-model.debounce.500ms="search"
                            type="text"
                            placeholder="Cari kategori..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm
                                   focus:ring-teal-200 focus:border-teal-400 transition"
                        >
                        <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 flex-wrap">
                        <select
                            x-model="limit"
                            class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200"
                        >
                            <option value="5">5 baris</option>
                            <option value="10">10 baris</option>
                            <option value="25">25 baris</option>
                        </select>

                        <button @click="openImportModal()" class="ui-btn-secondary">
                            Import Excel
                        </button>

                        <button @click="openModal()" class="ui-btn-primary">
                            Tambah
                        </button>
                    </div>

                </div>
            </div>

            {{-- Table --}}
            <div class="ui-card mt-6 relative">

                {{-- Loading Overlay --}}
                <div
                    x-show="isLoading && items.length === 0"
                    class="absolute inset-0 bg-white z-10 flex items-center justify-center"
                >
                    <svg class="animate-spin h-6 w-6 text-teal-600"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </div>

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th @click="sortBy('name')" class="cursor-pointer">
                                    <div class="flex items-center gap-1">
                                        Nama Kategori
                                        <template x-if="sortField === 'name'">
                                            <span x-text="sortDirection === 'asc' ? '↑' : '↓'"></span>
                                        </template>
                                    </div>
                                </th>
                                <th>Slug</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="(item, index) in items" :key="item.id">
                                <tr>
                                    <td x-text="index + 1"></td>
                                    <td class="font-medium text-slate-900" x-text="item.name"></td>
                                    <td class="text-slate-500" x-text="item.slug"></td>
                                    <td class="text-right space-x-3">
                                        <button
                                            @click="openModal(item)"
                                            class="text-teal-600 hover:text-teal-800 font-medium"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            @click="deleteItem(item.id)"
                                            class="text-rose-600 hover:text-rose-800 font-medium"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="!isLoading && items.length === 0">
                                <td colspan="4" class="ui-empty">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Load More --}}
                <div
                    x-show="hasMorePages"
                    class="p-4 border-t border-slate-100 flex justify-center bg-slate-50"
                >
                    <button
                        @click="loadMore()"
                        :disabled="isLoading"
                        class="ui-btn-secondary"
                    >
                        <span x-show="!isLoading">Muat Lebih Banyak</span>
                        <span x-show="isLoading">Memuat...</span>
                    </button>
                </div>

            </div>
        </div>

        {{-- Modal Form --}}
        <div x-show="isModalOpen" style="display:none" class="ui-modal-backdrop">
            <div class="ui-modal">

                <div class="ui-modal__header">
                    <h3 class="ui-modal__title" x-text="modalTitle"></h3>
                </div>

                <div class="ui-modal__body space-y-4">
                    <div>
                        <label class="ui-label">Nama Kategori</label>
                        <input
                            type="text"
                            x-model="form.name"
                            @keydown.enter="saveData()"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                   focus:ring-teal-200 focus:border-teal-400"
                            :class="{'border-rose-500': errors.name}"
                            placeholder="Contoh: Makanan Ringan"
                        >
                        <template x-if="errors.name">
                            <p class="text-xs text-rose-600 mt-1" x-text="errors.name[0]"></p>
                        </template>
                    </div>
                </div>

                <div class="ui-modal__footer">
                    <button @click="closeModal()" class="ui-btn-secondary">
                        Batal
                    </button>
                    <button @click="saveData()" :disabled="isSaving" class="ui-btn-primary">
                        <span x-show="!isSaving">Simpan</span>
                        <span x-show="isSaving">Menyimpan...</span>
                    </button>
                </div>

            </div>
        </div>

        {{-- Import Modal --}}
        <div x-show="isImportModalOpen" style="display:none" class="ui-modal-backdrop">
            <div class="ui-modal">

                <div class="ui-modal__header">
                    <h3 class="ui-modal__title">Import Kategori</h3>
                </div>

                <div class="ui-modal__body space-y-4">
                    <p class="ui-muted">
                        Upload file Excel (.xlsx) untuk input data massal.
                    </p>

                    <button
                        @click="downloadTemplate()"
                        class="text-sm text-teal-600 hover:underline"
                    >
                        Download Template Excel
                    </button>

                    <div>
                        <label class="ui-label">Pilih File</label>
                        <input
                            type="file"
                            @change="handleFileChange"
                            accept=".xlsx,.xls"
                            class="block w-full text-sm text-slate-600"
                        >
                        <p class="text-xs text-slate-400 mt-1">Max 2MB</p>
                    </div>
                </div>

                <div class="ui-modal__footer">
                    <button @click="closeImportModal()" class="ui-btn-secondary">
                        Batal
                    </button>
                    <button
                        @click="submitImport()"
                        :disabled="isImporting"
                        class="ui-btn-primary"
                    >
                        <span x-show="!isImporting">Upload & Proses</span>
                        <span x-show="isImporting">Mengimport...</span>
                    </button>
                </div>

            </div>
        </div>

    </div>
</x-layouts.app>
