export default () => ({
    // STATE
    isModalOpen: false,
    isSaving: false,
    modalTitle: 'Tambah Kategori',
    errors: {},
    form: {
        id: null,
        name: '',
    },
    
    // Import State
    isImportModalOpen: false,
    isImporting: false,
    importFile: null,

    // Delete Confirmation State
    deleteId: null,
    isDeleteModalOpen: false,

    // INITIALIZATION
    init() {
    },

    // MODAL & FORM HELPERS
    openModal(item = null) {
        this.errors = {};
        this.isModalOpen = true;

        if (item) {
            this.modalTitle = 'Edit Kategori';
            this.form.id = item.id;
            this.form.name = item.name;
        } else {
            this.modalTitle = 'Tambah Kategori';
            this.form.id = null;
            this.form.name = '';
        }
    },

    closeModal() {
        this.isModalOpen = false;
        setTimeout(() => {
            this.form.id = null;
            this.form.name = '';
            this.errors = {};
        }, 300); 
    },

    // CRUD LOGIC
    async saveData() {
        this.isSaving = true;
        this.errors = {};

        const isEdit = this.form.id !== null;
        const url = isEdit ? `/categories/${this.form.id}` : `/categories`;
        const method = isEdit ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                },
                body: JSON.stringify({ name: this.form.name })
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    this.errors = data.errors || {};
                    throw new Error('Mohon periksa inputan Anda.');
                }
                throw new Error(data.message || 'Terjadi kesalahan sistem.');
            }

            this.closeModal();
            this.$dispatch('refresh-table');
            
            Alpine.store('notif').success(data.message || 'Data berhasil disimpan');

        } catch (error) {
            console.error(error);
            Alpine.store('notif').error(error.message);
        } finally {
            this.isSaving = false;
        }
    },

    confirmDelete(id) {
        this.deleteId = id;
        this.isDeleteModalOpen = true;
    },

    cancelDelete() {
        this.deleteId = null;
        this.isDeleteModalOpen = false;
    },

    async deleteItem() {
        if (!this.deleteId) return;

        try {
            const response = await fetch(`/categories/${this.deleteId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                }
            });

            const data = await response.json();

            if (data.success || response.ok) {
                this.$dispatch('refresh-table');
                Alpine.store('notif').success('Data berhasil dihapus');
            } else {
                throw new Error(data.message || 'Gagal menghapus data');
            }
        } catch (error) {
            Alpine.store('notif').error(error.message);
        } finally {
            this.isDeleteModalOpen = false;
            this.deleteId = null;
        }
    },

    // IMPORT LOGIC
    openImportModal() {
        this.isImportModalOpen = true;
        this.importFile = null;
        const fileInput = document.getElementById('fileInput');
        if(fileInput) fileInput.value = ''; 
    },

    closeImportModal() {
        this.isImportModalOpen = false;
    },

    downloadTemplate() {
        window.location.href = '/categories/template/download';
    },

    handleFileChange(event) {
        this.importFile = event.target.files[0];
    },

    async submitImport() {
        if (!this.importFile) {
            Alpine.store('notif').info('Silakan pilih file terlebih dahulu');
            return;
        }

        this.isImporting = true;
        let formData = new FormData();
        formData.append('file', this.importFile);

        try {
            const response = await fetch('/categories/import', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) throw new Error(data.message || 'Gagal Import');

            this.closeImportModal();
            this.$dispatch('refresh-table');
            
            Alpine.store('notif').success(data.message || 'Import berhasil diproses');

        } catch (error) {
            Alpine.store('notif').error(error.message);
        } finally {
            this.isImporting = false;
        }
    }
});