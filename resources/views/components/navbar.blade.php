<header class="sticky top-0 z-40 bg-white/95 dark:bg-[#0F1B2E]/95 backdrop-blur border-b border-slate-200 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="h-10 w-10 overflow-hidden rounded-xl bg-[#17365D] shadow-sm shrink-0">
                    <img src="{{ asset('images/brand/pesan-bangun-logo.png') }}" alt="Logo Pesan Bangun" class="h-full w-full object-cover">
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-[#17365D] dark:text-white">PESAN BANGUN</span>
                    <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400">Katalog Toko Bangunan Lokal</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-600 hover:text-[#17365D] hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/10' }}">
                    Beranda
                </a>
                <a href="{{ route('stores.index') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('stores.*') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-600 hover:text-[#17365D] hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/10' }}">
                    Toko Bangunan
                </a>
                <a href="{{ route('products.index') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-600 hover:text-[#17365D] hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/10' }}">
                    Katalog Produk
                </a>
                <a href="{{ route('about') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('about') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-600 hover:text-[#17365D] hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/10' }}">
                    Tentang Kami
                </a>
            </nav>

            {{-- Auth CTA & Theme Toggle --}}
            <div class="hidden md:flex items-center gap-2.5">
                <button type="button" data-theme-toggle aria-label="Ganti mode tampilan"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-amber-400 dark:hover:bg-slate-700 transition cursor-pointer">
                    <i data-lucide="moon" class="h-4 w-4 dark:hidden"></i>
                    <i data-lucide="sun" class="h-4 w-4 hidden dark:inline"></i>
                </button>

                @auth
                    @php
                        $dashboardRoute = auth()->user()->isAdmin() ? route('admin.dashboard') : route('owner.dashboard');
                    @endphp
                    <a href="{{ $dashboardRoute }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1f4575] transition shadow-sm">
                        <i data-lucide="layout-dashboard" class="h-4 w-4 text-[#F59E0B]"></i>
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 transition cursor-pointer">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-2 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition shadow-sm">
                        <i data-lucide="store" class="h-4 w-4"></i>
                        Login Mitra
                    </a>
                @endauth
            </div>

            {{-- Mobile Controls --}}
            <div class="flex md:hidden items-center gap-2">
                <button type="button" data-theme-toggle aria-label="Ganti mode tampilan"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-amber-400 dark:hover:bg-slate-700 cursor-pointer">
                    <i data-lucide="moon" class="h-5 w-5 dark:hidden"></i>
                    <i data-lucide="sun" class="h-5 w-5 hidden dark:inline"></i>
                </button>

                <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-[#0F1B2E]">
        <div class="px-4 py-4 space-y-1.5">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-700 dark:text-slate-300' }}">Beranda</a>
            <a href="{{ route('stores.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('stores.*') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-700 dark:text-slate-300' }}">Toko Bangunan</a>
            <a href="{{ route('products.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-700 dark:text-slate-300' }}">Katalog Produk</a>
            <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('about') ? 'bg-[#17365D]/10 text-[#17365D] dark:bg-white/15 dark:text-white' : 'text-slate-700 dark:text-slate-300' }}">Tentang Kami</a>
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-col gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('owner.dashboard') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#17365D] px-4 py-2.5 text-sm font-semibold text-white">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-2.5 text-sm font-semibold text-[#17365D]">
                        Login Mitra
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
