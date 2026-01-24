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
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200 focus:border-teal-400"
                    :class="{'border-rose-500': errors.name}"
                    placeholder="Contoh: Makanan Ringan"
                >
                <template x-if="errors.name">
                    <p class="text-xs text-rose-600 mt-1" x-text="errors.name[0]"></p>
                </template>
            </div>
        </div>

        <div class="ui-modal__footer">
            <button @click="closeModal()" class="ui-btn-secondary">Batal</button>
            <button @click="saveData()" :disabled="isSaving" class="ui-btn-primary">
                <span x-show="!isSaving">Simpan</span>
                <span x-show="isSaving">Menyimpan...</span>
            </button>
        </div>
    </div>
</div>