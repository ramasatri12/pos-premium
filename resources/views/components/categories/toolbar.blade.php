<div class="ui-card">
    <div class="ui-card__body flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        {{-- Search --}}
        <div class="relative w-full md:w-64">
            <input
                x-model.debounce.500ms="search"
                type="text"
                placeholder="Cari kategori..."
                class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-teal-200 focus:border-teal-400 transition"
            >
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        {{-- Actions --}}
        <div class="flex gap-2 flex-wrap">
            <select x-model="limit" class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200">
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