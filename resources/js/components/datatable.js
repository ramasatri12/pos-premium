export default (initialInput) => ({
    config: typeof initialInput === 'string' 
        ? { url: initialInput, columns: [] } 
        : initialInput,

    items: [],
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

        this.$watch('limit', () => { 
            this.fetchData(this.config.url, true); 
        });

        window.addEventListener('refresh-table', () => {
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
            if (!res.ok) throw new Error('Gagal memuat data');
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
            if(window.Alpine && window.Alpine.store('notif')) {
                window.Alpine.store('notif').error('Gagal memuat tabel');
            }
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
    
    sortBy(field) {
        if (this.sortField === field) {
            this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            this.sortField = field;
            this.sortDirection = 'desc';
        }
        this.fetchData(this.config.url, true);
    }
});