<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Pesan Bangun')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/pesan-bangun-logo.png') }}">
    <script>
        (() => {
            if (localStorage.getItem('pesan_bangun_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800 dark:bg-[#0B1322] dark:text-slate-100 antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar --}}
        <aside id="dashboard-sidebar" class="hidden lg:flex lg:w-64 lg:flex-col bg-[#17365D] text-white shrink-0">
            <div class="flex h-16 items-center gap-2.5 px-5 border-b border-white/10">
                <div class="h-9 w-9 overflow-hidden rounded-xl bg-white/10 shrink-0">
                    <img src="{{ asset('images/brand/pesan-bangun-logo.png') }}" alt="Logo Pesan Bangun" class="h-full w-full object-cover">
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight">PESAN BANGUN</span>
                    <span class="block text-[11px] text-slate-300">
                        {{ auth()->user()->isAdmin() ? 'Panel Admin' : 'Panel Mitra Toko' }}
                    </span>
                </div>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1 text-sm">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.stores.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.stores.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="store" class="h-4 w-4"></i>
                        Kelola Toko
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="tags" class="h-4 w-4"></i>
                        Kategori Produk
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="package" class="h-4 w-4"></i>
                        Seluruh Produk
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="users" class="h-4 w-4"></i>
                        Data Pengguna
                    </a>
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.subscriptions.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="credit-card" class="h-4 w-4"></i>
                        Langganan Mitra
                    </a>
                @else
                    <a href="{{ route('owner.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('owner.dashboard') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('owner.store.edit') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('owner.store.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="store" class="h-4 w-4"></i>
                        Profil Toko
                    </a>
                    <a href="{{ route('owner.products.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('owner.products.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="package" class="h-4 w-4"></i>
                        Produk Saya
                    </a>
                    <a href="{{ route('owner.subscriptions.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('owner.subscriptions.*') ? 'bg-[#F59E0B] text-[#17365D] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="credit-card" class="h-4 w-4"></i>
                        Langganan
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-white/10">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium text-slate-300 hover:bg-white/10 transition">
                        <i data-lucide="globe" class="h-4 w-4"></i>
                        Lihat Website Publik
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="mb-3 text-xs">
                    <span class="block font-semibold text-white truncate">{{ auth()->user()->name }}</span>
                    <span class="block text-slate-300 truncate">{{ auth()->user()->email }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-white hover:bg-white/20 transition cursor-pointer">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white dark:bg-[#0F1B2E] border-b border-slate-200 dark:border-slate-800 px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button id="dash-menu-btn" type="button" aria-label="Toggle menu dashboard"
                            class="lg:hidden rounded-lg border border-slate-200 dark:border-slate-700 p-2 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#17365D] dark:text-white truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" data-theme-toggle aria-label="Ganti mode tampilan"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-amber-400 dark:hover:bg-slate-700 transition cursor-pointer">
                        <i data-lucide="moon" class="h-4 w-4 dark:hidden"></i>
                        <i data-lucide="sun" class="h-4 w-4 hidden dark:inline"></i>
                    </button>
                    <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 hover:text-[#17365D] dark:hover:text-white">
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        Beranda Publik
                    </a>
                    <span class="rounded-full bg-[#17365D]/10 dark:bg-white/15 px-3 py-1 text-xs font-semibold text-[#17365D] dark:text-amber-300">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Pemilik Toko' }}
                    </span>
                </div>
            </header>

            {{-- Mobile Nav Dropdown for Dashboard --}}
            <div id="dash-mobile-nav" class="hidden lg:hidden bg-[#17365D] text-white px-4 py-3 space-y-1 text-sm">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('admin.stores.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Kelola Toko</a>
                    <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Kategori Produk</a>
                    <a href="{{ route('admin.products.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Seluruh Produk</a>
                    <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Data Pengguna</a>
                    <a href="{{ route('admin.subscriptions.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Langganan Mitra</a>
                @else
                    <a href="{{ route('owner.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('owner.store.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Profil Toko</a>
                    <a href="{{ route('owner.products.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Produk Saya</a>
                    <a href="{{ route('owner.subscriptions.index') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">Langganan</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-white/10">
                    @csrf
                    <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-amber-300">Keluar</button>
                </form>
            </div>

            <main class="dashboard-main flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <x-flash-message />
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('dash-menu-btn');
            const nav = document.getElementById('dash-mobile-nav');
            if (btn && nav) {
                btn.addEventListener('click', () => nav.classList.toggle('hidden'));
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
