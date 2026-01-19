<div 
    class="fixed top-4 right-4 z-50 flex flex-col gap-2 w-full max-w-sm pointer-events-none"
    x-data
>
    <template x-for="item in $store.notif.items" :key="item.id">
        <div 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-x-8"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-8"
            class="pointer-events-auto bg-white border shadow-lg rounded-xl p-4 flex items-start gap-3 relative overflow-hidden"
            :class="{
                'border-teal-100 shadow-teal-100/50': item.type === 'success',
                'border-rose-100 shadow-rose-100/50': item.type === 'error',
                'border-slate-100 shadow-slate-100/50': item.type === 'info',
            }"
        >
            {{-- Icon Based on Type --}}
            <div class="shrink-0">
                <template x-if="item.type === 'success'">
                    <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </template>
                <template x-if="item.type === 'error'">
                    <div class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center text-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                </template>
                <template x-if="item.type === 'info'">
                    <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </template>
            </div>

            {{-- Message --}}
            <div class="flex-1 pt-1">
                <p class="text-sm font-medium text-slate-800" x-text="item.message"></p>
            </div>

            {{-- Close Button --}}
            <button @click="$store.notif.remove(item.id)" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            {{-- Progress Bar (Optional Visual Flair) --}}
            <div 
                class="absolute bottom-0 left-0 h-0.5 bg-current opacity-20 w-full animate-[shrink_3s_linear_forwards]"
                :class="{
                    'text-teal-500': item.type === 'success',
                    'text-rose-500': item.type === 'error',
                    'text-slate-500': item.type === 'info',
                }"
            ></div>
        </div>
    </template>
</div>

<style>
@keyframes shrink { from { width: 100%; } to { width: 0%; } }
</style>