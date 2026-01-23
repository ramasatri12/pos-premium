<div class="ui-card mt-6 relative">

    {{-- Loading Overlay --}}
    <div x-show="isLoading && items.length === 0" class="absolute inset-0 bg-white z-10 flex items-center justify-center">
        <svg class="animate-spin h-6 w-6 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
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
                            <button @click="openModal(item)" class="text-teal-600 hover:text-teal-800 font-medium">Edit</button>
                            <button 
                                @click="confirmDelete(item.id)" 
                                class="text-rose-600 hover:text-rose-800 font-medium"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                </template>

                <tr x-show="!isLoading && items.length === 0">
                    <td colspan="4" class="ui-empty">Tidak ada data ditemukan</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Load More --}}
    <div x-show="hasMorePages" class="p-4 border-t border-slate-100 flex justify-center bg-slate-50">
        <button @click="loadMore()" :disabled="isLoading" class="ui-btn-secondary">
            <span x-show="!isLoading">Muat Lebih Banyak</span>
            <span x-show="isLoading">Memuat...</span>
        </button>
    </div>
</div>