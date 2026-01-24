<x-layouts.app>
    <x-slot:title>Kelola Kategori</x-slot>

    <div x-data="categoryForm" class="space-y-6">

        <div x-data="datatable('{{ route('categories.index') }}')">
            <x-categories.toolbar />
            <x-categories.table />
        </div>

        {{-- Modals --}}
        <x-categories.form-modal />
        <x-categories.import-modal />
        
        {{-- TAMBAHKAN INI --}}
        <x-categories.delete-modal />

    </div>
</x-layouts.app>