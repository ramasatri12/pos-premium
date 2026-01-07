export default () => ({
    // --- STATE UTAMA ---
    search: '',
    categoryId: '',
    products: [],
    cart: [],
    isLoading: false,
    currentTime: '',

    // --- STATE MODAL VARIAN ---
    modalVariantOpen: false,
    tempProduct: null,
    selectedVariantId: null,

    // --- STATE PEMBAYARAN (INI YANG KURANG/BELUM JALAN) ---
    modalPaymentOpen: false,
    paymentMethod: 'cash',
    payAmount: 0,
    note: '',
    isProcessing: false,

    init() {
        this.fetchProducts();
        this.startClock();
        
        this.$watch('search', () => this.fetchProducts());
        this.$watch('categoryId', () => this.fetchProducts());
        
        const savedCart = localStorage.getItem('pos_cart');
        if(savedCart) {
            this.cart = JSON.parse(savedCart);
        }
        
        this.$watch('cart', (val) => {
            localStorage.setItem('pos_cart', JSON.stringify(val));
        });
    },

    startClock() {
        setInterval(() => {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }, 1000);
    },

    fetchProducts() {
        this.isLoading = true;
        const params = new URLSearchParams({
            search: this.search,
            category_id: this.categoryId
        });

        fetch(`/pos/search?${params}`)
            .then(res => res.json())
            .then(data => {
                this.products = data.data; 
            })
            .finally(() => {
                this.isLoading = false;
            });
    },

    // --- LOGIC CART & VARIAN ---

    handleClickProduct(product) {
        if (product.has_variant && product.raw_variants.length > 0) {
            this.openVariantModal(product);
        } else {
            if(product.raw_variants && product.raw_variants.length > 0) {
                this.addToCartDirectly(product, product.raw_variants[0]);
            } else {
                alert('Data produk tidak valid (tidak ada varian default)');
            }
        }
    },

    addToCartDirectly(product, variant) {
        if(variant.stock <= 0) {
            this.playSound('error'); 
            alert('Stok Habis!');
            return;
        }
        this.pushToCart(product, variant);
        this.playSound('beep');
    },

    openVariantModal(product) {
        this.tempProduct = product;
        this.selectedVariantId = null;
        this.modalVariantOpen = true;
    },

    closeVariantModal() {
        this.modalVariantOpen = false;
        this.tempProduct = null;
        this.selectedVariantId = null;
    },

    getSelectedVariant() {
        if(!this.tempProduct || !this.selectedVariantId) return null;
        return this.tempProduct.raw_variants.find(v => v.id === this.selectedVariantId);
    },

    confirmVariantSelection() {
        const variant = this.getSelectedVariant();
        if(variant) {
            this.addToCartDirectly(this.tempProduct, variant);
            this.closeVariantModal();
        }
    },

    pushToCart(product, variant) {
        const existingItemIndex = this.cart.findIndex(item => item.variant_id === variant.id);

        if (existingItemIndex > -1) {
            if (this.cart[existingItemIndex].qty < variant.stock) {
                this.cart[existingItemIndex].qty++;
            } else {
                alert('Stok maksimal tercapai!');
            }
        } else {
            this.cart.push({
                product_id: product.id,
                variant_id: variant.id,
                name: product.name,
                variant_name: product.has_variant ? variant.name : null,
                price: parseFloat(variant.price),
                cost_price: parseFloat(variant.cost_price),
                qty: 1,
                stock: variant.stock,
                sku: variant.sku
            });
        }
    },

    updateQty(index, amount) {
        const item = this.cart[index];
        const newQty = item.qty + amount;

        if (newQty <= 0) {
            if(confirm('Hapus item ini?')) {
                this.cart.splice(index, 1);
            }
        } else if (newQty > item.stock) {
            alert('Stok tidak cukup!');
        } else {
            item.qty = newQty;
        }
    },

    clearCart() {
        if(confirm('Kosongkan keranjang?')) {
            this.cart = [];
        }
    },

    // --- LOGIC PEMBAYARAN (FIXED) ---

    // GANTI YANG LAMA DENGAN INI
    processPayment() {
        if(this.cart.length === 0) return;
        
        // Reset Form
        this.paymentMethod = 'cash';
        this.payAmount = 0; 
        this.note = '';
        
        // Buka Modal (Ubah variabel state langsung)
        this.modalPaymentOpen = true; 
    },

    closePaymentModal() {
        this.modalPaymentOpen = false;
    },

    calculateChange() {
        if (this.paymentMethod !== 'cash') return 0;
        return this.payAmount - this.grandTotal;
    },

    submitTransaction() {
        if (this.paymentMethod === 'cash' && this.calculateChange() < 0) {
            alert('Uang pembayaran kurang!');
            return;
        }

        if (this.paymentMethod !== 'cash') {
            this.payAmount = this.grandTotal;
        }

        this.isProcessing = true;

        const payload = {
            items: this.cart,
            total_amount: this.subtotal,
            pay_amount: this.payAmount,
            payment_method: this.paymentMethod,
            note: this.note,
            customer_id: null 
        };

        fetch('/pos/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Transaksi gagal');
            return data;
        })
        .then(data => {
            this.playSound('success'); 
            
            if(data.data.change > 0) {
                alert(`Transaksi Berhasil! \nKembalian: ${this.formatRupiah(data.data.change)}`);
            } else {
                alert('Transaksi Berhasil!');
            }

            this.cart = [];
            localStorage.removeItem('pos_cart');
            this.closePaymentModal();
            this.fetchProducts(); 
        })
        .catch(err => {
            this.playSound('error');
            alert(err.message);
        })
        .finally(() => {
            this.isProcessing = false;
        });
    },

    // --- HELPERS ---

    get subtotal() {
        return this.cart.reduce((total, item) => total + (item.price * item.qty), 0);
    },

    get grandTotal() {
        return this.subtotal; 
    },

    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    },

    playSound(type = 'beep') {
        const audio = document.getElementById('beepSound');
        if(audio && type === 'beep') {
            audio.currentTime = 0;
            audio.play().catch(e => console.log('Audio play failed', e));
        }
    }
});