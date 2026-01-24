<x-layouts.app title="Pengaturan Toko">
    
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="ui-card">
                <div class="ui-card__header">
                    <h3 class="ui-card__title">Informasi Toko (Untuk Struk)</h3>
                </div>
                <div class="ui-card__body space-y-4">
                    
                    {{-- Nama Toko --}}
                    <div>
                        <label class="ui-label mb-1 block">Nama Toko</label>
                        <input type="text" name="shop_name" value="{{ settings('shop_name') }}" class="w-full rounded-xl border-slate-200 focus:ring-teal-200 focus:border-teal-400">
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="ui-label mb-1 block">Alamat</label>
                        <textarea name="shop_address" rows="2" class="w-full rounded-xl border-slate-200 focus:ring-teal-200 focus:border-teal-400">{{ settings('shop_address') }}</textarea>
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="ui-label mb-1 block">No. Telepon</label>
                        <input type="text" name="shop_phone" value="{{ settings('shop_phone') }}" class="w-full rounded-xl border-slate-200 focus:ring-teal-200 focus:border-teal-400">
                    </div>

                    {{-- Footer Struk --}}
                    <div>
                        <label class="ui-label mb-1 block">Footer Struk (Catatan Bawah)</label>
                        <input type="text" name="printer_footer" value="{{ settings('printer_footer') }}" class="w-full rounded-xl border-slate-200 focus:ring-teal-200 focus:border-teal-400">
                    </div>

                </div>
                <div class="p-5 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="ui-btn ui-btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="mt-4 bg-emerald-50 text-emerald-700 p-3 rounded-xl border border-emerald-100 text-sm">
                    {{ session('success') }}
                </div>
            @endif
        </form>
    </div>

</x-layouts.app>