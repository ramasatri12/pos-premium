export default () => ({
    // STATE
    search: '',
    categoryId: '',
    products: [],
    cart: [],
    isLoading: false,
    currentTime: '',

    // State Modal & Mobile
    modalVariantOpen: false,
    tempProduct: null,
    selectedVariantId: null,
    mobileCartOpen: false, 

    // State Pembayaran
    modalPaymentOpen: false,
    paymentMethod: 'cash',
    cashAmount: 0,
    note: '',
    isProcessing: false,
    searchController: null,

    modalSuccessOpen: false,
    lastInvoiceNo: null,
    lastTransactionId: null,
    lastChangeAmount: 0,

    // INIT
    init() {
        this.fetchProducts();
        this.startClock();
        
        this.$watch('search', () => this.fetchProducts());
        this.$watch('categoryId', () => this.fetchProducts());
        
        try {
            const savedCart = localStorage.getItem('pos_cart');
            if(savedCart) this.cart = JSON.parse(savedCart);
        } catch (e) {
            console.error('Cart corrupted, resetting', e);
            localStorage.removeItem('pos_cart');
            this.cart = [];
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

    // DATA FETCHING
    fetchProducts() {
        if (this.searchController) {
            this.searchController.abort();
        }
        this.searchController = new AbortController();

        this.isLoading = true;
        const params = new URLSearchParams({
            search: this.search,
            category_id: this.categoryId
        });

        fetch(`/pos/search?${params}`, { signal: this.searchController.signal })
            .then(res => res.json())
            .then(data => {
                this.products = data.data; 
                this.isLoading = false;
            }).catch(err => {
                if (err.name === 'AbortError') return;
                console.error('Fetch error:', err);
                this.isLoading = false;
            })
            .finally(() => {
                this.isLoading = false;
            });
    },

    // PRODUCT ACTIONS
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
            Alpine.store('notif').error('Stok produk habis!');
            return;
        }
        this.pushToCart(product, variant);
        this.playSound('beep');
    },

    // VARIANT MODAL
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

    // CART LOGIC
    pushToCart(product, variant) {
        // console.log('Mencoba masuk keranjang:', product.name);
        
        const existingItemIndex = this.cart.findIndex(item => item.variant_id === variant.id);

        if (existingItemIndex > -1) {
            if (this.cart[existingItemIndex].qty < variant.stock) {
                this.cart[existingItemIndex].qty++;
            } else {
                Alpine.store('notif').error('Maksimal stok tercapai!');
            }
        } else {
            this.cart.push({
                product_id: product.id,
                variant_id: variant.id,
                name: product.name,
                variant_name: product.has_variant ? variant.name : null,
                
                price: Number(variant.price) || 0,
                cost_price: Number(variant.cost_price) || 0,
                stock: Number(variant.stock) || 0,
                
                qty: 1,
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
            Alpine.store('notif').error('Stok tidak mencukupi untuk menambah jumlah!');
        } else {
            item.qty = newQty;
        }
    },

    clearCart() {
        if(confirm('Kosongkan keranjang?')) {
            this.cart = [];
            localStorage.removeItem('pos_cart');
            this.mobileCartOpen = false;
        }
    },

    // PAYMENT LOGIC
    processPayment() {
        if(this.cart.length === 0) return;
        
        this.paymentMethod = 'cash';
        this.cashAmount = 0; 
        this.note = '';
        
        this.mobileCartOpen = false; 
        this.modalPaymentOpen = true; 
    },

    closePaymentModal() {
        this.modalPaymentOpen = false;
    },

    calculateChange() {
        if (this.paymentMethod !== 'cash') return 0;
        return this.cashAmount - this.grandTotal;
    },

    submitTransaction() {
        if (this.paymentMethod === 'cash' && this.calculateChange() < 0) {
            Alpine.store('notif').error('Uang pembayaran kurang!');
            return;
        }

        if (this.paymentMethod !== 'cash') {
            this.cashAmount = this.grandTotal;
        }

        this.isProcessing = true;

        const payload = {
            items: this.cart,
            total_amount: this.subtotal,
            cash_amount: this.cashAmount,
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
            this.lastTransactionId = data.data.id;
            this.lastInvoiceNo = data.data.invoice_no; 
            this.lastChangeAmount = data.data.change;

            this.cart = [];
            localStorage.removeItem('pos_cart');
            this.closePaymentModal();
            this.modalSuccessOpen = true; 

        })
        .catch(err => {
            this.playSound('error');
            Alpine.store('notif').error(err.message || 'Terjadi kesalahan sistem');
        })
        .finally(() => {
            this.isProcessing = false;
        });
    },

    printLastTransaction() {
        if (!this.lastInvoiceNo) return;

        const printUrl = `/transactions/${this.lastTransactionId}/print`;
        const iframe = document.getElementById('receiptFrame');
        
        const originalTitle = document.title;
        
        const safeFilename = `STRUK-${this.lastInvoiceNo.replace(/[\/\\:]/g, '-')}`;

        iframe.src = printUrl;

        iframe.onload = () => {
            document.title = safeFilename;

            iframe.contentWindow.focus();
            iframe.contentWindow.print();

            setTimeout(() => {
                document.title = originalTitle;
            }, 1000); 
        };
    },

    startNewTransaction() {
        this.modalSuccessOpen = false;
        this.lastInvoiceNo = null;
        this.lastChangeAmount = 0;
        this.fetchProducts();
    },

    get subtotal() {
        const total = this.cart.reduce((total, item) => {
            const price = Number(item.price) || 0;
            const qty = Number(item.qty) || 0;
            return total + (price * qty);
        }, 0);
        return Math.round(total);
    },

    get grandTotal() {
        return this.subtotal; 
    },

    formatRupiah(number) {
        if (!number || isNaN(number)) number = 0;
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