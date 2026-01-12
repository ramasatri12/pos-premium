export default () => ({
    isOpen: false,
    mode: 'create', // create | edit
    isLoading: false,
    form: {
        id: null,
        name: '',
        email: '',
        password: '',
        role: 'staff' // default
    },
    errors: {},

    openCreate() {
        this.resetForm();
        this.mode = 'create';
        this.isOpen = true;
    },

    openEdit(user) {
        this.resetForm();
        this.mode = 'edit';
        this.form.id = user.id;
        this.form.name = user.name;
        this.form.email = user.email;
        // Password dikosongkan saat edit
        this.form.role = user.roles[0] ? user.roles[0].name : 'staff'; 
        this.isOpen = true;
    },

    close() {
        this.isOpen = false;
        this.errors = {};
    },

    resetForm() {
        this.form = { id: null, name: '', email: '', password: '', role: 'staff' };
        this.errors = {};
    },

    submit() {
        this.isLoading = true;
        this.errors = {};

        const method = this.mode === 'create' ? 'POST' : 'PUT';
        const url = this.mode === 'create' 
            ? '/users' 
            : `/users/${this.form.id}`;

        axios({ method, url, data: this.form })
            .then(res => {
                window.dispatchEvent(new CustomEvent('refresh-datatable'));
                this.close();
                alert(res.data.message);
            })
            .catch(err => {
                if (err.response && err.response.status === 422) {
                    this.errors = err.response.data.errors;
                } else {
                    alert(err.response?.data?.message || 'Terjadi kesalahan');
                }
            })
            .finally(() => {
                this.isLoading = false;
            });
    }
});