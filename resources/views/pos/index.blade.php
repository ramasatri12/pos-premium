<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kasir') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @media screen and (max-width: 768px) {
            input, select, textarea { font-size: 16px !important; }
        }
    </style>
</head>
<body 
    class="bg-slate-50 h-screen overflow-hidden flex flex-col font-sans antialiased" 
    x-data="posSystem"
>

    {{-- HEADER (Minimalis) --}}
    <header class="h-14 bg-white border-b border-slate-200 flex items-center justify-between px-4 shrink-0 z-20">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="p-2 rounded-lg hover:bg-slate-100 text-slate-500" title="Kembali ke Dashboard">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-lg font-bold text-slate-800 tracking-tight">{{ config('app.name') }}</h1>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="text-right hidden md:block">
                <div class="text-xs text-slate-500">Kasir</div>
                <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</div>
            </div>
            <div class="bg-teal-50 text-teal-700 px-3 py-1 rounded-full text-xs font-mono font-bold" x-text="currentTime"></div>
        </div>
    </header>

    {{-- MAIN CONTENT (Flex Layout) --}}
    <main class="flex-1 flex overflow-hidden relative">
        
        {{-- LEFT COLUMN: PRODUCT CATALOG               --}}
        <div class="flex-1 flex flex-col bg-slate-50 relative w-full">
            
            {{-- Search & Filter Bar --}}
            <div class="p-3 md:p-4 bg-white border-b border-slate-100 flex gap-2 md:gap-3 shadow-sm z-10">
                <div class="relative flex-1">
                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input 
                        type="text" 
                        x-model.debounce.300ms="search" 
                        placeholder="Cari nama / scan barcode..." 
                        class="w-full pl-10 pr-4 py-2 bg-slate-100 border-transparent rounded-xl focus:bg-white focus:border-teal-500 focus:ring-teal-200 transition text-sm"
                        autofocus
                    >
                </div>
                
                {{-- Category Select --}}
                <select x-model="categoryId" class="w-32 md:w-40 bg-slate-100 border-transparent rounded-xl text-sm focus:bg-white focus:border-teal-500 focus:ring-teal-200">
                    <option value="">Semua</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Product Grid --}}
            <div class="flex-1 overflow-y-auto p-3 md:p-4 scroll-smooth">
                
                {{-- Loading State --}}
                <div x-show="isLoading" class="flex items-center justify-center h-64">
                    <svg class="animate-spin h-8 w-8 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>

                <div x-show="!isLoading && products.length === 0" class="text-center py-20">
                    <div class="inline-flex bg-slate-100 p-4 rounded-full mb-3 text-slate-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <p class="text-slate-500">Produk tidak ditemukan</p>
                </div>

                <div x-show="!isLoading && products.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-4 pb-24 md:pb-4">
                    <template x-for="product in products" :key="product.id">
                        <div 
                            @click="handleClickProduct(product)"
                            class="bg-white rounded-xl border border-slate-100 shadow-sm p-3 cursor-pointer hover:border-teal-400 hover:shadow-md transition group relative overflow-hidden"
                        >
                            {{-- Image --}}
                            <div class="aspect-square bg-slate-100 rounded-lg mb-3 overflow-hidden relative">
                                <template x-if="product.image_url">
                                    <img :src="product.image_url" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </template>
                                <template x-if="!product.image_url">
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                </template>
                                
                                {{-- Stok Badge --}}
                                <div class="absolute top-1 right-1 bg-black/60 backdrop-blur text-white text-[10px] px-1.5 py-0.5 rounded-md font-medium">
                                    Stok: <span x-text="product.stats.total_stock"></span>
                                </div>
                            </div>

                            {{-- Info --}}
                            <div>
                                <h3 class="font-medium text-slate-800 text-sm leading-tight line-clamp-2 h-9" x-text="product.name"></h3>
                                
                                <div class="mt-2 font-bold text-teal-600">
                                    <template x-if="product.stats.price_formatted.toString().includes('-')">
                                        <span>Rp <span x-text="product.stats.price_formatted"></span></span>
                                    </template>
                                
                                    <template x-if="!product.stats.price_formatted.toString().includes('-')">
                                        <span x-text="formatRupiah(product.price)"></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- MOBILE FLOATING BAR (Muncul cuma di HP)    --}}
        <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 z-30 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
            <button 
                @click="mobileCartOpen = true"
                class="w-full bg-teal-600 text-white rounded-xl py-3 px-4 flex justify-between items-center shadow-lg active:scale-95 transition"
            >
                <div class="flex items-center gap-2">
                    <div class="bg-white/20 px-2 py-0.5 rounded text-xs font-bold" x-text="cart.length"></div>
                    <span class="text-sm font-medium">Item</span>
                </div>
                <div class="font-bold text-lg" x-text="formatRupiah(grandTotal)"></div>
            </button>
        </div>

        {{-- RIGHT COLUMN: CART (Responsive Drawer)     --}}
        
        <div 
            x-show="mobileCartOpen" 
            x-transition.opacity
            class="fixed inset-0 bg-black/50 z-40 md:hidden"
            @click="mobileCartOpen = false"
        ></div>

        {{-- Container Cart --}}
        <div 
            class="fixed inset-y-0 right-0 w-full md:w-96 bg-white border-l border-slate-200 flex flex-col shadow-2xl z-50 transform transition-transform duration-300 md:relative md:translate-x-0 md:z-auto md:shadow-xl"
            :class="mobileCartOpen ? 'translate-x-0' : 'translate-x-full md:translate-x-0'"
        >
            
            {{-- Cart Header --}}
            <div class="p-4 border-b border-slate-100 bg-white flex justify-between items-center">
                <div class="flex items-center gap-3">
                    {{-- Tombol Back (Cuma Mobile) --}}
                    <button @click="mobileCartOpen = false" class="md:hidden text-slate-500 hover:text-slate-800 p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <div>
                        <h2 class="font-bold text-lg text-slate-800">Keranjang</h2>
                        <div class="text-xs text-slate-400">
                            <span x-text="cart.length"></span> Item ditambahkan
                        </div>
                    </div>
                </div>
                
                <button @click="clearCart()" class="text-xs text-rose-500 hover:text-rose-700 font-medium" x-show="cart.length > 0">
                    Kosongkan
                </button>
            </div>

            {{-- Cart Items (Scrollable) --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/50">
                
                {{-- Empty Cart --}}
                <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-slate-400 opacity-60">
                    <svg class="w-16 h-16 mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <p class="text-sm font-medium">Keranjang Kosong</p>
                    <p class="text-xs mt-1 md:block hidden">Pilih produk di sebelah kiri</p>
                    <button @click="mobileCartOpen = false" class="text-xs mt-4 text-teal-600 font-bold md:hidden">Tutup & Pilih Produk</button>
                </div>

                {{-- Cart List Loop --}}
                <template x-for="(item, index) in cart" :key="index">
                    <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm flex gap-3 group">
                        <div class="flex flex-col items-center justify-between bg-slate-100 rounded-lg w-8 py-1">
                            <button @click="updateQty(index, 1)" class="text-teal-600 hover:bg-white rounded w-6 h-6 flex items-center justify-center transition">+</button>
                            <span class="text-xs font-bold text-slate-700" x-text="item.qty"></span>
                            <button @click="updateQty(index, -1)" class="text-rose-500 hover:bg-white rounded w-6 h-6 flex items-center justify-center transition">-</button>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h4 class="text-sm font-medium text-slate-800 line-clamp-1" x-text="item.name"></h4>
                                <span class="text-xs font-bold text-slate-900" x-text="formatRupiah(item.price * item.qty)"></span>
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5" x-text="item.variant_name || '-'"></div>
                            <div class="text-xs text-slate-400 mt-0.5" x-text="'@ ' + formatRupiah(item.price)"></div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Cart Footer --}}
            <div class="p-4 bg-white border-t border-slate-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                
                <div class="space-y-2 mb-4 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-medium" x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Pajak (0%)</span>
                        <span class="font-medium">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-slate-900 pt-2 border-t border-dashed border-slate-200">
                        <span>Total</span>
                        <span x-text="formatRupiah(grandTotal)"></span>
                    </div>
                </div>

                <button 
                    @click="processPayment()"
                    :disabled="cart.length === 0"
                    class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-teal-600/20 disabled:opacity-50 disabled:shadow-none transition transform active:scale-95 flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Bayar Sekarang
                </button>
            </div>
        </div>

    </main>

    {{-- AUDIO --}}
    <audio id="beepSound" src="{{ asset('sounds/beep.mp3') }}" preload="auto"></audio>

    {{-- MODALS & NOTIFICATIONS --}}

    <div 
        x-show="modalSuccessOpen" 
        style="display: none;"
        class="ui-modal-backdrop z-[60]" {{-- Z-index tinggi biar nutupin yang lain --}}
        x-transition.opacity
    >
        <div 
            class="ui-modal w-full max-w-md text-center p-6"
            x-transition.scale
        >
            {{-- Icon Sukses Animasi --}}
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-teal-100 mb-6">
                <svg class="h-8 w-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h3 class="text-2xl font-bold text-slate-800 mb-2">Transaksi Berhasil!</h3>
            <p class="text-slate-500 mb-6">Pembayaran telah diterima.</p>

            {{-- Info Kembalian (Highlight) --}}
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 mb-6">
                <div class="text-sm text-slate-500 mb-1">Kembalian</div>
                <div class="text-3xl font-bold text-teal-600" x-text="formatRupiah(lastChangeAmount)"></div>
            </div>

            {{-- Action Buttons --}}
            <div class="space-y-3">
                {{-- Tombol Cetak (Primary) --}}
                <button 
                    @click="printLastTransaction()" 
                    class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 transition shadow-lg shadow-slate-800/20"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Struk
                </button>

                {{-- Tombol Transaksi Baru (Secondary) --}}
                <button 
                    @click="startNewTransaction()" 
                    class="w-full bg-white border border-slate-200 text-slate-700 font-bold py-3 rounded-xl hover:bg-slate-50 transition"
                >
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>

    {{-- IFRAME HANTU (Untuk Print Background) --}}
    <iframe id="receiptFrame" class="hidden w-0 h-0 absolute"></iframe>

    @include('pos.partials.variant-modal')
    @include('pos.partials.payment-modal')
    <x-toast-notification />

</body>
</html>