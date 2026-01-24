export default () => ({
    isOpen: false,
    isLoading: false,
    isEdit: false,
    
    form: {
        id: null,
        name: '',
        category_id: '',
        description: '',
        has_variant: false,
    },
    
    imageFile: null,
    imagePreview: null,
    variants: [],

    deleteId: null,
    isDeleteModalOpen: false,

    init() {
        window.addEventListener('open-product-modal', (event) => {
            const payload = event.detail; 
            const item = (payload && payload.detail) ? payload.detail : null;
            this.openModal(item);
        });

        this.$watch('form.has_variant', (value) => {
            if (!value) {
                
                if (this.variants.length !== 1) {
                    this.variants = [this.createEmptyVariant()];
                }
                this.variants[0].name = null; 
            } else {
                if (this.variants.length === 0) {
                    this.addVariant();
                }
            }
        });
    },

    // MODAL ACTIONS
    openModal(item = null) {
        this.isOpen = true;
        this.imageFile = null;
        this.imagePreview = null;
        
        const fileInput = document.getElementById('fileInput');
        if(fileInput) fileInput.value = '';

        if (item) {
            this.isEdit = true;
            this.form.id = item.id;
            this.form.name = item.name;
            this.form.category_id = item.category_id || item.category?.id;
            this.form.description = item.description;
            this.form.has_variant = !!item.has_variant;
            this.imagePreview = item.image_url || null;
            if (item.raw_variants && item.raw_variants.length > 0) {
                this.variants = item.raw_variants.map(v => ({
                    id: v.id,
                    name: v.name,
                    sku: v.sku,
                    cost_price: v.cost_price,
                    price: v.price,
                    stock: v.stock,
                }));
            } else {
                this.variants = [this.createEmptyVariant()];
                this.imagePreview = null;
            }

        } else {
            this.isEdit = false;
            this.form.id = null;
            this.form.name = '';
            this.form.category_id = '';
            this.form.description = '';
            this.form.has_variant = false;
            this.variants = [this.createEmptyVariant()];
        }
    },

    closeModal() {
        this.isOpen = false;
    },

    // VARIANT LOGIC
    createEmptyVariant() {
        return { id: null, name: '', sku: '', cost_price: 0, price: 0, stock: 0 };
    },

    addVariant() {
        this.variants.push(this.createEmptyVariant());
    },

    removeVariant(index) {
        if (this.variants.length > 1) {
            this.variants.splice(index, 1);
        } else {
            Alpine.store('notif').info("Minimal harus ada satu harga produk.");
        }
    },

    // FILE HANDLING
    handleFileUpload(event) {
        const file = event.target.files[0];
        if (file && file.size > 2 * 1024 * 1024) { 
            Alpine.store('notif').error('Ukuran file maksimal 2MB');
            event.target.value = '';
            return;
        }
        this.imageFile = file;

        if (file) {
            this.imagePreview = URL.createObjectURL(file);
        }
    },

    // SUBMIT LOGIC
    async submitForm() {
        this.isLoading = true;

        try {
            const formData = new FormData();
            
            formData.append('name', this.form.name);
            formData.append('category_id', this.form.category_id);
            formData.append('description', this.form.description || '');
            formData.append('has_variant', this.form.has_variant ? '1' : '0');

            if (this.isEdit) {
                formData.append('_method', 'PUT'); 
            }

            if (this.imageFile) {
                formData.append('image', this.imageFile);
            }

            this.variants.forEach((variant, index) => {
                if (variant.id) formData.append(`variants[${index}][id]`, variant.id);
                
                if (this.form.has_variant) {
                    formData.append(`variants[${index}][name]`, variant.name);
                }
                
                formData.append(`variants[${index}][sku]`, variant.sku || '');
                formData.append(`variants[${index}][cost_price]`, variant.cost_price);
                formData.append(`variants[${index}][price]`, variant.price);
                formData.append(`variants[${index}][stock]`, variant.stock);
            });

            const url = this.isEdit 
                ? `/products/${this.form.id}` 
                : `/products`;

            const response = await fetch(url, {
                method: 'POST', 
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    const firstError = Object.values(data.errors)[0][0];
                    throw new Error(firstError);
                }
                throw new Error(data.message || 'Gagal menyimpan data');
            }

            this.closeModal();
            this.$dispatch('refresh-table'); 
            Alpine.store('notif').success(data.message || 'Produk berhasil disimpan');

        } catch (error) {
            console.error(error);
            Alpine.store('notif').error(error.message);
        } finally {
            this.isLoading = false;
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
            const response = await fetch(`/products/${this.deleteId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            const data = await response.json();

            if (data.success || response.ok) {
                this.$dispatch('refresh-table');
                Alpine.store('notif').success('Produk berhasil dihapus');
            } else {
                throw new Error(data.message || 'Gagal menghapus produk');
            }
        } catch (error) {
            Alpine.store('notif').error(error.message);
        } finally {
            this.isDeleteModalOpen = false;
            this.deleteId = null;
        }
    }
});