<x-layouts.app>
    <x-slot:title>Manajemen User</x-slot>

    {{-- Scope: userForm (Handle Modal & Save) --}}
    <div x-data="userForm" class="space-y-6">

        {{-- Scope: datatable (Handle List & Search) --}}
        <div x-data="datatable('{{ route('users.index') }}')">

            {{-- Toolbar --}}
            <div class="ui-card">
                <div class="ui-card__body flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- Search --}}
                    <div class="relative w-full md:w-64">
                        <input
                            x-model.debounce.500ms="search"
                            type="text"
                            placeholder="Cari nama / email..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm
                                   focus:ring-teal-200 focus:border-teal-400 transition"
                        >
                        <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 flex-wrap">
                        <select
                            x-model="limit"
                            class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-teal-200"
                        >
                            <option value="5">5 baris</option>
                            <option value="10">10 baris</option>
                            <option value="25">25 baris</option>
                        </select>

                        {{-- Tombol Tambah memanggil openCreate() dari user-form.js --}}
                        <button @click="openCreate()" class="ui-btn-primary">
                            Tambah User
                        </button>
                    </div>

                </div>
            </div>

            {{-- Table --}}
            <div class="ui-card mt-6 relative">

                {{-- Loading Overlay --}}
                <div
                    x-show="isLoading && items.length === 0"
                    class="absolute inset-0 bg-white z-10 flex items-center justify-center"
                >
                    <svg class="animate-spin h-6 w-6 text-teal-600"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </div>

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th @click="sortBy('name')" class="cursor-pointer">
                                    <div class="flex items-center gap-1">
                                        Nama
                                        <template x-if="sortField === 'name'">
                                            <span x-text="sortDirection === 'asc' ? '↑' : '↓'"></span>
                                        </template>
                                    </div>
                                </th>
                                <th>Email</th>
                                <th>Role</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="(item, index) in items" :key="item.id">
                                <tr>
                                    <td x-text="index + 1"></td>
                                    
                                    {{-- Nama --}}
                                    <td class="font-medium text-slate-900" x-text="item.name"></td>
                                    
                                    {{-- Email --}}
                                    <td class="text-slate-500" x-text="item.email"></td>
                                    
                                    {{-- Role Badge --}}
                                    <td>
                                        <span class="ui-badge" 
                                              :class="{
                                                  'ui-badge-success': item.roles && item.roles[0] && item.roles[0].name === 'owner',
                                                  'ui-badge-info': item.roles && item.roles[0] && item.roles[0].name === 'super-admin',
                                                  'ui-badge-warning': item.roles && item.roles[0] && item.roles[0].name === 'staff'
                                              }"
                                              x-text="item.roles && item.roles[0] ? item.roles[0].name.toUpperCase() : '-'">
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-right space-x-3">
                                        <button
                                            @click="openEdit(item)"
                                            class="text-teal-600 hover:text-teal-800 font-medium"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            @click="deleteItem(item.id)"
                                            class="text-rose-600 hover:text-rose-800 font-medium"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="!isLoading && items.length === 0" style="display:none">
                                <td colspan="5" class="ui-empty">
                                    Tidak ada user ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Load More --}}
                <div
                    x-show="hasMorePages"
                    class="p-4 border-t border-slate-100 flex justify-center bg-slate-50"
                    style="display:none"
                >
                    <button
                        @click="loadMore()"
                        :disabled="isLoading"
                        class="ui-btn-secondary"
                    >
                        <span x-show="!isLoading">Muat Lebih Banyak</span>
                        <span x-show="isLoading">Memuat...</span>
                    </button>
                </div>

            </div>
        </div>

        {{-- Modal Form (Create / Edit) --}}
        <div x-show="isOpen" style="display:none" class="ui-modal-backdrop" x-transition.opacity>
            <div class="ui-modal" @click.away="close()">

                <div class="ui-modal__header">
                    <h3 class="ui-modal__title" x-text="mode === 'create' ? 'Tambah User Baru' : 'Edit User'"></h3>
                </div>

                <form @submit.prevent="submit">
                    <div class="ui-modal__body space-y-4">
                        
                        {{-- Nama --}}
                        <div>
                            <label class="ui-label">Nama Lengkap</label>
                            <input
                                type="text"
                                x-model="form.name"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                       focus:ring-teal-200 focus:border-teal-400"
                                :class="{'border-rose-500': errors.name}"
                                placeholder="Contoh: Budi Santoso"
                            >
                            <template x-if="errors.name">
                                <p class="text-xs text-rose-600 mt-1" x-text="errors.name[0]"></p>
                            </template>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="ui-label">Email</label>
                            <input
                                type="email"
                                x-model="form.email"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                       focus:ring-teal-200 focus:border-teal-400"
                                :class="{'border-rose-500': errors.email}"
                                placeholder="email@toko.com"
                            >
                            <template x-if="errors.email">
                                <p class="text-xs text-rose-600 mt-1" x-text="errors.email[0]"></p>
                            </template>
                        </div>

                        {{-- Role --}}
                        <div>
                            <label class="ui-label">Role / Jabatan</label>
                            <select 
                                x-model="form.role"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white
                                       focus:ring-teal-200 focus:border-teal-400"
                            >
                                @foreach($roles as $role)
                                    <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                            <template x-if="errors.role">
                                <p class="text-xs text-rose-600 mt-1" x-text="errors.role[0]"></p>
                            </template>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="ui-label">
                                Password
                                <span x-show="mode === 'edit'" class="text-xs text-slate-400 font-normal ml-1">(Kosongkan jika tidak ubah)</span>
                            </label>
                            <input
                                type="password"
                                x-model="form.password"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                                       focus:ring-teal-200 focus:border-teal-400"
                                :class="{'border-rose-500': errors.password}"
                                placeholder="******"
                            >
                            <template x-if="errors.password">
                                <p class="text-xs text-rose-600 mt-1" x-text="errors.password[0]"></p>
                            </template>
                        </div>

                    </div>

                    <div class="ui-modal__footer">
                        <button type="button" @click="close()" class="ui-btn-secondary">
                            Batal
                        </button>
                        <button type="submit" :disabled="isLoading" class="ui-btn-primary">
                            <span x-show="!isLoading">Simpan</span>
                            <span x-show="isLoading">Menyimpan...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-layouts.app>