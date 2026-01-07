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
        // Init logic if needed
    },

    openModal(data) {
        // Data 'row' dari datatable dikirim kesini
        this.isOpen = true;
        this.productName = data.name;
        
        // Load variants dari data yang dikirim datatable (raw_variants)
        // Pastikan Resource Product lu ngirim raw_variants
        this.variants = data.raw_variants || [];
        
        // Kalau varian cuma 1 (Simple Product), auto select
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
    },

    submitAdjustment() {
        this.isLoading = true;

        fetch('/inventory/adjust', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(this.form)
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal menyimpan');
            return data;
        })
        .then(data => {
            alert('Berhasil: ' + data.message);
            this.closeModal();
            this.$dispatch('refresh-datatable'); // Refresh tabel produk
        })
        .catch(err => {
            alert(err.message);
        })
        .finally(() => {
            this.isLoading = false;
        });
    }
});