<div
    x-show="isDeleteModalOpen"
    style="display: none"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm"
>
    {{-- Modal Content --}}
    <div
        @click.outside="cancelDelete()"
        class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center transform transition-all"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    >
        {{-- Icon Warning Besar --}}
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 mb-6">
            <svg class="h-8 w-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
        </div>

        <h3 class="text-xl font-bold text-slate-900 mb-2">
            Hapus Kategori Ini?
        </h3>
        
        <p class="text-sm text-slate-500 mb-8">
            Data yang dihapus <span class="font-bold text-rose-600">tidak dapat dikembalikan</span>. Pastikan kategori ini tidak sedang dipakai oleh produk apapun.
        </p>

        <div class="grid grid-cols-2 gap-3">
            <button
                @click="cancelDelete()"
                class="w-full py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition active:scale-95"
            >
                Batal
            </button>
            <button
                @click="deleteItem()"
                class="w-full py-2.5 px-4 rounded-xl bg-rose-600 text-white font-semibold shadow-lg shadow-rose-200 hover:bg-rose-700 hover:shadow-rose-300 transition active:scale-95"
            >
                Ya, Hapus
            </button>
        </div>
    </div>
</div>