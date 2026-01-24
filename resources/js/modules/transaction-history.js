export default () => ({
    detailModalOpen: false,
    isLoadingDetail: false,
    trx: null,

    init() {
        window.addEventListener('open-transaction-detail', (event) => {
            this.openDetailModal(event.detail.id);
        });
    },

    openDetailModal(id) {
        this.detailModalOpen = true;
        this.isLoadingDetail = true;
        this.trx = null;

        fetch(`/transactions/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            }
        }).then(res => {
            if (!res.ok) throw new Error('Gagal memuat data');
            return res.json();
        }).then(data => {
            this.trx = data;
        }).catch(err => {
            alert(err.message || 'Terjadi kesalahan');
            this.detailModalOpen = false;
        }).finally(() => {
            this.isLoadingDetail = false;
        });
    },
    closeDetail() {
        this.detailModalOpen = false;
    },

    printStruk() {
        if (!this.trx || !this.trx.invoice_no) return;

        const url = `/transactions/${this.trx.id}/print`;
        window.open(url, '_blank', 'width=400,height=600');
    }
});