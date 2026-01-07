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
    variants: [],

    init() {
        // LISTENER FIX: Handle data dari Blade dengan benar
        window.addEventListener('open-product-modal', (event) => {
            // Blade ngirim: { detail: row } (Edit) atau { detail: null } (Create)
            // Alpine nerima di event.detail
            
            // Jadi item ada di event.detail.detail
            const payload = event.detail; 
            const item = (payload && payload.detail) ? payload.detail : null;
            
            this.openModal(item);
        });

        this.$watch('form.has_variant', (value) => {
            if (!value) {
                // Jika pindah ke simple, dan varian kosong/banyak, reset jadi 1
                if (this.variants.length !== 1) {
                    this.variants = [this.createEmptyVariant()];
                }
                // Hapus nama varian di row pertama biar bersih
                this.variants[0].name = null;
            } else {
                if (this.variants.length === 0) {
                    this.addVariant();
                }
            }
        });
    },

    openModal(item = null) {
        this.isOpen = true;
        this.imageFile = null;
        if(document.getElementById('fileInput')) document.getElementById('fileInput').value = '';

        if (item) {
            // MODE EDIT
            this.isEdit = true;
            this.form.id = item.id; // <--- INI PENTING, HARUS KEISI
            this.form.name = item.name;
            this.form.category_id = item.category_id || item.category?.id; // Handle relation
            this.form.description = item.description;
            this.form.has_variant = !!item.has_variant;

            // Load Variants dari Raw Data (Resource)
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
            }

        } else {
            // MODE CREATE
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
            alert("Minimal harus ada satu baris harga.");
        }
    },

    handleFileUpload(event) {
        const file = event.target.files[0];
        if (file && file.size > 2 * 1024 * 1024) {
            alert('Maksimal 2MB');
            event.target.value = '';
            return;
        }
        this.imageFile = file;
    },

    async submitForm() {
        this.isLoading = true;

        try {
            const formData = new FormData();
            
            formData.append('name', this.form.name);
            formData.append('category_id', this.form.category_id);
            formData.append('description', this.form.description || '');
            formData.append('has_variant', this.form.has_variant ? '1' : '0');

            if (this.isEdit) {
                formData.append('_method', 'PUT'); // METHOD SPOOFING
            }

            if (this.imageFile) {
                formData.append('image', this.imageFile);
            }

            this.variants.forEach((variant, index) => {
                if (variant.id) formData.append(`variants[${index}][id]`, variant.id);
                if (this.form.has_variant) formData.append(`variants[${index}][name]`, variant.name);
                
                formData.append(`variants[${index}][sku]`, variant.sku || '');
                formData.append(`variants[${index}][cost_price]`, variant.cost_price);
                formData.append(`variants[${index}][price]`, variant.price);
                formData.append(`variants[${index}][stock]`, variant.stock);
            });

            // Pastikan URL valid
            const url = this.isEdit 
                ? `/products/${this.form.id}` 
                : `/products`;

            console.log('Submitting to:', url); // Debugging

            const response = await fetch(url, {
                method: 'POST', // Selalu POST karena _method: PUT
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
                throw new Error(data.message || 'Gagal menyimpan');
            }

            alert(data.message || 'Berhasil!');
            this.closeModal();
            this.$dispatch('refresh-datatable');

        } catch (error) {
            console.error(error);
            alert(error.message);
        } finally {
            this.isLoading = false;
        }
    }
});