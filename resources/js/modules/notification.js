export default {
    items: [],

    add(message, type = 'info') {
        const id = Date.now();
        this.items.push({ id, message, type });

        setTimeout(() => {
            this.remove(id);
        }, 3000);
    },
    remove(id) {
        this.items = this.items.filter(item => item.id !== id);
    },
    success(message) {
        this.add(message, 'success');
    },
    error(message) {
        this.add(message, 'error');
    },
    info(message) {
        this.add(message, 'info');
    }
};