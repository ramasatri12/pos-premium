export default () => ({
    isOpen: false,
    isLoading: false,
    productName: '',
    variants: [],
    
    form: {
        product_variant_id: '',
        type: 'adjustment_plus',
        amount: '',
        note: ''
    },
    init() {
        window.addEventListener('open-adjustment-modal', (event) => {
            const data = event.detail;
            this.openModal(data);
        });
    },

    openModal(data) {
        this.isOpen = true;
        this.productName = data.name;
        
        this.variants = data.raw_variants || [];
        
        if (this.variants.length === 1) {
            this.form.product_variant_id = this.variants[0].id;
        } else {
            this.form.product_variant_id = '';
        }

        this.form.amount = '';
        this.form.note = '';
        this.form.type = 'adjustment_plus';
    },

    closeModal() {
        this.isOpen = false;
        setTimeout(() => {
            this.productName = '';
            this.variants = [];
            this.form.amount = '';
            this.form.note = '';
        }, 300);
    },
    async submitAdjustment() {
        this.isLoading = true;

        try {
            const response = await fetch('/inventory/adjust', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(this.form)
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    const firstError = Object.values(data.errors)[0][0];
                    throw new Error(firstError);
                }
                throw new Error(data.message || 'Gagal menyimpan penyesuaian stok');
            }

            this.closeModal();
            this.$dispatch('refresh-table');
            
            if(window.Alpine && window.Alpine.store('notif')) {
                window.Alpine.store('notif').success(data.message || 'Stok berhasil disesuaikan');
            }

        } catch (error) {
            console.error(error);
            if(window.Alpine && window.Alpine.store('notif')) {
                window.Alpine.store('notif').error(error.message);
            }
        } finally {
            this.isLoading = false;
        }
    }
});