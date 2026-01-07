<div class="flex items-center gap-4">

    {{-- User Info --}}
    <div class="hidden sm:block text-right leading-tight">
        <div class="text-sm font-semibold text-slate-900">
            {{ Auth::user()->name }}
        </div>
        <div class="text-xs text-slate-500 capitalize">
            {{ Auth::user()->getRoleNames()->first() }}
        </div>
    </div>

    {{-- Avatar --}}
    <div class="h-10 w-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-semibold">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>

</div>
