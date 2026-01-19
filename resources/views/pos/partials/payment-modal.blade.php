<div 
    x-show="modalPaymentOpen" 
    style="display: none;"
    class="ui-modal-backdrop"
    x-transition.opacity
>
    <div 
        class="ui-modal w-full max-w-2xl"
        @click.away="modalPaymentOpen = false" {{-- Klik luar = tutup (opsional) --}}
        x-transition.scale
    >
        <div class="ui-modal__header bg-slate-50">
            <h3 class="ui-modal__title">Pembayaran</h3>
            <button @click="closePaymentModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <div class="ui-modal__body grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- KIRI: Ringkasan --}}
            <div class="space-y-4">
                <div class="bg-teal-50 p-4 rounded-xl border border-teal-100 text-center">
                    <div class="text-sm text-teal-600 font-medium mb-1">Total Tagihan</div>
                    <div class="text-3xl font-bold text-teal-800" x-text="formatRupiah(grandTotal)"></div>
                </div>

                <div>
                    <label class="ui-label mb-2 block">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button 
                            @click="paymentMethod = 'cash'"
                            :class="paymentMethod === 'cash' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="py-2 rounded-lg text-sm font-medium border transition"
                        >
                            Tunai
                        </button>
                        <button 
                            @click="paymentMethod = 'qris'"
                            :class="paymentMethod === 'qris' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="py-2 rounded-lg text-sm font-medium border transition"
                        >
                            QRIS
                        </button>
                        <button 
                            @click="paymentMethod = 'transfer'"
                            :class="paymentMethod === 'transfer' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="py-2 rounded-lg text-sm font-medium border transition"
                        >
                            Transfer
                        </button>
                    </div>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="ui-label mb-1 block">Catatan (Opsional)</label>
                    <textarea x-model="note" rows="2" class="w-full rounded-lg border-slate-200 text-sm focus:ring-teal-200 focus:border-teal-400" placeholder="Contoh: Tanpa struk..."></textarea>
                </div>
            </div>

            {{-- KANAN: Input Uang --}}
            <div class="space-y-4">
                
                {{-- Input Amount --}}
                <div x-show="paymentMethod === 'cash'">
                    <label class="ui-label mb-1 block">Uang Diterima</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-400 font-bold">Rp</span>
                        <input 
                            type="number" 
                            x-model="cashAmount" 
                            class="w-full text-2xl font-bold text-right pl-12 pr-4 rounded-xl border-slate-200 py-3 focus:ring-teal-200 focus:border-teal-400"
                            placeholder="0"
                            min="0"
                        >
                    </div>
                    <div class="text-right text-xs text-slate-400 mt-1 font-medium" x-show="cashAmount > 0">
                        Terbaca: <span x-text="formatRupiah(cashAmount)" class="text-teal-600"></span>
                    </div>
                </div>

                {{-- Quick Buttons (Cash Only) --}}
                <div x-show="paymentMethod === 'cash'" class="grid grid-cols-2 gap-2">
                    
                    {{-- Tombol Uang Pas --}}
                    <button @click="cashAmount = grandTotal" class="py-2 px-3 rounded-lg bg-emerald-100 text-emerald-700 text-sm font-medium hover:bg-emerald-200 transition text-left flex justify-between items-center">
                        <span>Uang Pas</span>
                        <span class="opacity-70 text-xs" x-text="formatRupiah(grandTotal)"></span>
                    </button>

                    {{-- Tombol Pecahan 50rb --}}
                    <button @click="cashAmount = 50000" class="py-2 px-3 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200 transition text-left">
                        <span x-text="formatRupiah(50000)"></span>
                    </button>

                    {{-- Tombol Pecahan 100rb --}}
                    <button @click="cashAmount = 100000" class="py-2 px-3 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200 transition text-left">
                        <span x-text="formatRupiah(100000)"></span>
                    </button>

                     {{-- Suggest Next Amount (Smart Rounding) --}}
                    <button 
                        @click="cashAmount = Math.ceil(grandTotal / 10000) * 10000" 
                        x-show="grandTotal % 10000 !== 0" 
                        class="py-2 px-3 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200 transition text-left"
                    >
                        <span x-text="formatRupiah(Math.ceil(grandTotal / 10000) * 10000)"></span>
                    </button>
                </div>

                {{-- Non-Cash Message --}}
                <div x-show="paymentMethod !== 'cash'" class="bg-blue-50 p-4 rounded-xl text-blue-700 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <div class="font-bold">Menunggu Pembayaran</div>
                        <div class="text-blue-600/80 mt-1">Pastikan dana sudah masuk via QRIS/Transfer sebelum memproses.</div>
                    </div>
                </div>

                {{-- Kembalian --}}
                <div x-show="paymentMethod === 'cash'" class="pt-4 border-t border-slate-100 flex justify-between items-end">
                    <div class="text-sm text-slate-500">Kembalian</div>
                    <div class="text-2xl font-bold" :class="calculateChange() >= 0 ? 'text-slate-800' : 'text-rose-500'" x-text="formatRupiah(calculateChange())"></div>
                </div>

            </div>


        </div>

        <div class="ui-modal__footer">
            <button @click="closePaymentModal()" class="ui-btn ui-btn-secondary w-full md:w-auto">Batal</button>
            <button 
                @click="submitTransaction()" 
                :disabled="isProcessing || (paymentMethod === 'cash' && calculateChange() < 0)"
                class="ui-btn ui-btn-primary w-full md:w-auto flex-1 text-lg py-3"
            >
                <span x-show="!isProcessing">Proses Pembayaran</span>
                <span x-show="isProcessing">Memproses...</span>
            </button>
        </div>
    </div>
</div>