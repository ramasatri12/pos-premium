export default (initialInput) => ({
    // Hybrid Config: Support String (Kategori) dan Object (Produk)
    config: typeof initialInput === 'string' 
        ? { url: initialInput, columns: [] } 
        : initialInput,

    items: [], // Kita pakai 'items' untuk KEDUANYA
    nextPageUrl: null, 
    hasMorePages: false,
    
    isLoading: false,
    search: new URLSearchParams(window.location.search).get('search') || '',
    limit: 10,
    sortField: 'created_at',
    sortDirection: 'desc',
    
    init() {
        if (!this.config.url) return;

        this.fetchData(this.config.url, true); 

        this.$watch('search', (value) => {
            const currentUrl = new URL(window.location);
            if (value) currentUrl.searchParams.set('search', value);
            else currentUrl.searchParams.delete('search');
            
            window.history.replaceState(null, '', currentUrl);
            this.fetchData(this.config.url, true);
        });

        this.$watch('limit', () => { this.fetchData(this.config.url, true); });

        window.addEventListener('refresh-datatable', () => {
            this.fetchData(this.config.url, true);
        });
    },

    fetchData(targetUrl, reset = false) {
        if (!targetUrl) return;

        this.isLoading = true;

        const urlObj = new URL(targetUrl, window.location.origin);
        urlObj.searchParams.set('limit', this.limit);
        urlObj.searchParams.set('search', this.search);
        urlObj.searchParams.set('sort_field', this.sortField);
        urlObj.searchParams.set('sort_direction', this.sortDirection);
        urlObj.searchParams.set('mode', 'json');

        fetch(urlObj.toString(), {
            headers: { 
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json' 
            }
        })
        .then(res => {
            // Cek jika error server (HTML response)
            if (!res.ok) throw new Error('Server Error');
            return res.json();
        })
        .then(response => {
            const incomingData = response.data || [];
            const nextLink = (response.links?.next) || (response.next_page_url) || null;

            if (reset) {
                this.items = incomingData;
            } else {
                this.items = [...this.items, ...incomingData];
            }

            this.nextPageUrl = nextLink;
            this.hasMorePages = !!nextLink; 
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        })
        .finally(() => {
            this.isLoading = false;
        });
    },

    loadMore() {
        if (this.nextPageUrl && !this.isLoading) {
            this.fetchData(this.nextPageUrl, false);
        }
    },
    
    deleteItem(id) {
        if (!confirm('Hapus item ini?')) return;
        const baseUrl = this.config.url.split('?')[0];

        fetch(`${baseUrl}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.fetchData(this.config.url, true);
            alert(data.message || 'Berhasil');
        });
    }
});