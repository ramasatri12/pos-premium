<div x-show="isImportModalOpen" style="display:none" class="ui-modal-backdrop">
    <div class="ui-modal">
        <div class="ui-modal__header">
            <h3 class="ui-modal__title">Import Kategori</h3>
        </div>

        <div class="ui-modal__body space-y-4">
            <p class="ui-muted">Upload file Excel (.xlsx) untuk input data massal.</p>
            
            <button @click="downloadTemplate()" class="text-sm text-teal-600 hover:underline">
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
            <button @click="closeImportModal()" class="ui-btn-secondary">Batal</button>
            <button @click="submitImport()" :disabled="isImporting" class="ui-btn-primary">
                <span x-show="!isImporting">Upload & Proses</span>
                <span x-show="isImporting">Mengimport...</span>
            </button>
        </div>
    </div>
</div>