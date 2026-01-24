<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'TB Ucok Jaya') }}</title>
    
    {{-- Menggunakan font Inter agar konsisten dengan Dashboard --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 h-screen flex items-center justify-center relative overflow-hidden">

    {{-- Elemen Dekoratif (Background Blur) --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 bg-teal-400/20 rounded-full blur-3xl opacity-60"></div>
        <div class="absolute top-[20%] right-[10%] w-72 h-72 bg-blue-400/10 rounded-full blur-3xl opacity-60"></div>
        <div class="absolute -bottom-[10%] -right-[5%] w-80 h-80 bg-rose-400/10 rounded-full blur-3xl opacity-60"></div>
    </div>

    {{-- Card Login --}}
    <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-xl border border-slate-100 relative z-10">
        
        {{-- Header / Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-teal-50 rounded-xl mb-4">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">{{ config('app.name', 'POS App') }}</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola toko Anda</p>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="bg-rose-50 text-rose-600 text-sm p-3 rounded-xl mb-5 flex items-start gap-2 border border-rose-100">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf
            
            {{-- Input Email --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm 
                               focus:ring-2 focus:ring-teal-100 focus:border-teal-500 outline-none transition-all placeholder:text-slate-400"
                        placeholder="admin@toko.com">
                </div>
            </div>

            {{-- Input Password --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <input type="password" name="password" required
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm 
                               focus:ring-2 focus:ring-teal-100 focus:border-teal-500 outline-none transition-all placeholder:text-slate-400"
                        placeholder="••••••••">
                </div>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" 
                class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 rounded-xl transition-all duration-200 shadow-lg shadow-teal-600/20 active:scale-[0.98]">
                Masuk Sistem
            </button>
        </form>

        {{-- Footer --}}
        <div class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} TB Ucok Jaya.<br>
            All rights reserved.
        </div>
    </div>

</body>
</html>