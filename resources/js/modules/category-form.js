export default () => ({
    isModalOpen: false,
    isSaving: false,
    modalTitle: 'Tambah Kategori',
    errors: {},
    form: {
        id: null,
        name: '',
    },
    isImportModalOpen: false,
    isImporting: false,
    importFile: null,
    init () {

    },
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
        this.form.id = null;
        this.form.name = '';
    },
    saveData() {
        this.isSaving = true;
        this.errors = {};

        const isEdit = this.form.id !== null;
        const url = isEdit ? `/categories/${this.form.id}` : `/categories`;
        const method = isEdit ? 'PUT' : 'POST';

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content'),
            },
            body: JSON.stringify({
                name: this.form.name,
            })
        })
        .then(async res => {
            const data = await res.json();

            if (!res.ok) {
                if (res.status === 422) {
                    this.errors = data.errors || {};
                    throw new Error('Validasi gagal');
                }
                throw new Error(data.message || 'Terjadi kesalahan');
            }

            return data;
        })
        .then(data => {
            this.closeModal();
            this.$dispatch('refresh-table');
            alert(data.message || 'Data berhasil disimpan');
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => {
            this.isSaving = false;
        });
    },
    deleteItem(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) return;

        fetch(`/categories/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content'),
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                this.$dispatch('refresh-table');
            } else {
                alert(data.message || 'Gagal menghapus data');
            }
        });
    },
    openImportModal() {
        this.isImportModalOpen = true;
        this.importFile = null;

        if(document.getElementById('fileInput')) document.getElementById('fileInput').value = '';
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
    submitImport() {
        if (!this.importFile) {
            alert('Pilih file dulu!');
            return;
        }

        this.isImporting = true;

        let formData = new FormData();
        formData.append('file', this.importFile);

        fetch('/categories/import', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Gagal Import');
            }
            return data;
        })
        .then(data => {
            this.closeImportModal();
            this.$dispatch('refresh-table');
            alert(data.message);
        })
        .catch(error => {
            alert(error.message);
        })
        .finally(() => {
            this.isImporting = false;
        });
    }

});