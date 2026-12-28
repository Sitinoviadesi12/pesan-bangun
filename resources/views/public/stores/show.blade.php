@extends('layouts.app')

@section('title', $store->name . ' — Pesan Bangun')

@section('content')
    {{-- Store Header / Profile --}}
    <section class="bg-white dark:bg-[#0F1B2E] border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#17365D] dark:hover:text-white">Beranda</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                <a href="{{ route('stores.index') }}" class="hover:text-[#17365D] dark:hover:text-white">Toko Bangunan</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                <span class="font-medium text-[#17365D] dark:text-amber-400 truncate">{{ $store->name }}</span>
            </nav>

            <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
                <div class="h-56 sm:h-72 bg-[#17365D] relative overflow-hidden flex items-center justify-center p-4">
                    @if ($store->photo_url)
                        <img src="{{ $store->photo_url }}" alt="" aria-hidden="true"
                             class="absolute inset-0 h-full w-full object-cover blur-xl scale-110 brightness-75 select-none pointer-events-none">
                        <div class="absolute inset-0 bg-[#17365D]/25 pointer-events-none"></div>
                        <img src="{{ $store->photo_url }}" alt="Foto {{ $store->name }}"
                             class="relative z-10 max-h-full max-w-full w-auto h-full object-contain rounded-xl shadow-lg">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center px-4 text-center text-white/85">
                            <i data-lucide="image-off" class="h-10 w-10 text-[#F59E0B] mb-2"></i>
                            <span class="text-sm font-medium">Foto toko belum tersedia</span>
                            <span class="text-xs text-slate-300 mt-0.5">Menunggu foto depan toko dari pemilik {{ $store->name }}</span>
                        </div>
                    @endif
                </div>

                <div class="p-6 sm:p-8">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-5">
                            <div class="-mt-16 sm:-mt-20 relative z-10 h-24 w-24 shrink-0 overflow-hidden rounded-2xl border-4 border-white dark:border-slate-900 bg-white dark:bg-slate-800 shadow-md flex items-center justify-center">
                                @if ($store->logo_url)
                                    <img src="{{ $store->logo_url }}" alt="Logo {{ $store->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex flex-col items-center justify-center text-center px-2 text-[#17365D] dark:text-slate-200">
                                        <i data-lucide="building-2" class="h-8 w-8 mb-1"></i>
                                        <span class="text-[10px] font-medium leading-tight text-slate-500 dark:text-slate-400">Logo belum tersedia</span>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h1 class="text-2xl font-bold text-[#17365D] dark:text-white">{{ $store->name }}</h1>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 dark:bg-emerald-950/70 dark:border-emerald-800 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                        <i data-lucide="badge-check" class="h-3.5 w-3.5"></i>
                                        Mitra Terverifikasi
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600 dark:text-slate-300">
                                    <span class="inline-flex items-start gap-1.5">
                                        <i data-lucide="map-pin" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                                        <span>{{ $store->address }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <i data-lucide="phone" class="h-4 w-4 text-[#F59E0B] shrink-0"></i>
                                        <span>WhatsApp: <strong class="dark:text-white">{{ $store->formatted_whatsapp }}</strong></span>
                                    </span>
                                </div>

                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-3xl pt-1">
                                    {{ $store->description ?: 'Deskripsi toko belum tersedia. Informasi lengkap mengenai layanan dan pengiriman menunggu pembaruan dari pemilik toko.' }}
                                </p>
                            </div>
                        </div>

                        <div class="shrink-0 w-full lg:w-auto flex flex-col gap-2.5">
                            @if ($store->hasWhatsapp())
                                <a href="{{ $store->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex w-full lg:w-auto items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                                    <i data-lucide="message-circle" class="h-4 w-4"></i>
                                    Chat WhatsApp Toko
                                </a>
                            @else
                                <button type="button" disabled aria-disabled="true"
                                        class="inline-flex w-full lg:w-auto items-center justify-center gap-2 rounded-xl bg-slate-200 dark:bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 cursor-not-allowed">
                                    <i data-lucide="message-circle-off" class="h-4 w-4"></i>
                                    Chat WhatsApp Toko
                                </button>
                                <p class="text-xs text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 rounded-lg px-3 py-1.5 text-center lg:text-left">
                                    Kontak WhatsApp belum tersedia.
                                </p>
                            @endif

                            @if ($store->hasGoogleMaps())
                                <a href="{{ $store->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex w-full lg:w-auto items-center justify-center gap-2 rounded-xl border border-[#17365D] dark:border-slate-700 bg-white dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-[#17365D] dark:text-slate-100 hover:bg-[#17365D] hover:text-white transition">
                                    <i data-lucide="map-pinned" class="h-4 w-4"></i>
                                    Buka di Google Maps
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Store Product Catalog --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-xl font-bold text-[#17365D] dark:text-white">Katalog Produk {{ $store->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Menampilkan {{ $products->total() }} produk terdaftar dari toko ini.</p>
            </div>

            <form action="{{ route('stores.show', $store->slug) }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative">
                    <i data-lucide="search" class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari produk di toko ini..."
                           class="w-full sm:w-64 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 dark:text-slate-100 pl-10 pr-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                </div>

                <select name="kategori" aria-label="Filter kategori produk toko"
                        class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-xl bg-[#17365D] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $selectedCategory !== '')
                    <a href="{{ route('stores.show', $store->slug) }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 p-12 text-center">
                <i data-lucide="package-x" class="h-10 w-10 text-slate-400 mx-auto mb-3"></i>
                <h3 class="text-base font-semibold text-slate-800 dark:text-white">Belum ada produk yang tersedia</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    {{ ($search !== '' || $selectedCategory !== '') ? 'Coba ubah kata kunci pencarian atau pilih kategori lain.' : 'Pemilik toko belum menambahkan produk ke katalog ini.' }}
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
