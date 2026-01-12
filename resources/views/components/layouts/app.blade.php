<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.title') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased">
<div
    x-data="{ sidebarOpen:false }"
    class="min-h-screen"
>
    <!-- Mobile overlay -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"
        @click="sidebarOpen=false"
        style="display:none;"
    ></div>

    <!-- Sidebar -->
    <aside
        class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        {{-- Sidebar shell premium --}}
        <div class="h-full bg-white border-r border-slate-100">
            <x-sidebar />
        </div>
    </aside>

    <!-- Content wrapper -->
    <div class="lg:pl-72">
        <!-- Topbar / Navbar -->
        <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-100">
            <div class="h-16 px-4 lg:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile toggle -->
                    <button
                        type="button"
                        class="lg:hidden inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-700 hover:bg-slate-50"
                        @click="sidebarOpen=true"
                        aria-label="Open sidebar"
                    >
                        <!-- icon burger -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="leading-tight">
                        <div class="text-sm text-slate-500">{{ config('app.title') }}</div>
                        <h1 class="text-base lg:text-lg font-semibold text-slate-900">
                            {{ $title ?? 'Dashboard' }}
                        </h1>
                    </div>
                </div>

                {{-- slot kanan: profile / actions (tetap pakai navbar component kalau mau) --}}
                <div class="flex items-center gap-2">
                    <x-navbar :title="$title ?? 'Dashboard'" />
                </div>
            </div>
        </header>

        <main class="px-4 py-6 lg:px-8 lg:py-8">
            {{ $slot }}
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
