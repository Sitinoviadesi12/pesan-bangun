@extends('layouts.app')

@section('title', 'Pesan Bangun — Solusi Mudah Cari Material Bangunan Lokal')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-[#17365D] text-white">
        <img src="{{ asset('images/brand/hero-bg.jpg') }}" alt="" aria-hidden="true"
             class="absolute inset-0 h-full w-full object-cover object-center blur-[2px] scale-105 select-none pointer-events-none">
        <div class="absolute inset-0 bg-[#17365D]/55 pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#17365D]/75 border border-white/25 backdrop-blur-sm px-3.5 py-1.5 text-xs font-medium text-white shadow-xs">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5 text-white"></i>
                        Platform Katalog Multi-Toko Bangunan Lokal
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight tracking-tight">
                        Solusi Mudah Cari Material Bangunan
                    </h1>

                    <p class="text-base sm:text-lg text-slate-200 leading-relaxed max-w-2xl">
                        Temukan toko bangunan lokal terpercaya di sekitar Anda, bandingkan harga material bangunan secara transparan, dan lakukan pemesanan langsung ke WhatsApp toko pilihan Anda.
                    </p>

                    {{-- Search Bar Produk / Toko --}}
                    <form id="hero-search-form" action="{{ route('products.index') }}" method="GET"
                          class="bg-white dark:bg-slate-900 dark:border dark:border-slate-700 p-2 rounded-2xl shadow-lg flex flex-col sm:flex-row gap-2 max-w-2xl">
                        <div class="flex items-center gap-2 flex-1 px-3">
                            <i data-lucide="search" class="h-5 w-5 text-slate-400 shrink-0"></i>
                            <input type="text" name="q" placeholder="Cari semen, pasir, besi, cat, atau nama toko..."
                                   class="w-full py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none bg-transparent">
                        </div>

                        <div class="flex items-center gap-2 border-t sm:border-t-0 sm:border-l border-slate-200 dark:border-slate-700 pt-2 sm:pt-0 sm:pl-2">
                            <select id="hero-search-scope" aria-label="Pilih jenis pencarian"
                                    class="rounded-xl bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-100 focus:outline-none">
                                <option value="products">Produk</option>
                                <option value="stores">Toko Bangunan</option>
                            </select>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-5 py-2.5 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition cursor-pointer shrink-0">
                                Cari
                            </button>
                        </div>
                    </form>

                    <div class="flex flex-wrap items-center gap-6 pt-2 text-sm text-slate-300">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-white text-lg">{{ $stats['stores'] }}</span>
                            <span>Toko Aktif</span>
                        </div>
                        <span class="text-white/20">|</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-white text-lg">{{ $stats['products'] }}</span>
                            <span>Produk Material</span>
                        </div>
                        <span class="text-white/20">|</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-white text-lg">{{ $stats['categories'] }}</span>
                            <span>Kategori Utama</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-[#17365D]/75 backdrop-blur-sm border border-white/20 p-6 space-y-5 shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-white">Cara Kerja Pesan Bangun</span>
                            <span class="rounded-lg bg-[#F59E0B] px-2.5 py-1 text-xs font-semibold text-[#17365D]">Tanpa Ribet</span>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-start gap-3.5">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-[#F59E0B] font-bold text-sm">1</div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Cari Material atau Toko</h3>
                                    <p class="text-xs text-slate-200 mt-0.5">Telusuri katalog produk dari berbagai toko bangunan lokal yang telah diverifikasi.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3.5">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-[#F59E0B] font-bold text-sm">2</div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Bandingkan Harga & Stok</h3>
                                    <p class="text-xs text-slate-200 mt-0.5">Cek harga per satuan, deskripsi, dan status ketersediaan barang sebelum memesan.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3.5">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-[#F59E0B] font-bold text-sm">3</div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Pesan Langsung via WhatsApp</h3>
                                    <p class="text-xs text-slate-200 mt-0.5">Klik tombol pesan dan obrolan langsung terhubung ke WhatsApp pemilik toko terkait.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Produk --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Kategori Material</span>
                <h2 class="text-2xl font-bold text-[#17365D] dark:text-white mt-1">Jelajahi Berdasarkan Kebutuhan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#17365D] dark:text-amber-400 hover:text-[#F59E0B] transition">
                Lihat Semua Katalog
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-4">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['kategori' => $category->slug]) }}"
                   class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 shadow-xs hover:border-[#17365D] dark:hover:border-[#F59E0B] hover:shadow-md transition">
                    <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                                 class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-[#17365D] dark:text-slate-200">
                                <i data-lucide="{{ $category->icon ?: 'package' }}" class="h-7 w-7"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col items-center justify-between p-3 text-center">
                        <h3 class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-100 group-hover:text-[#17365D] dark:group-hover:text-[#F59E0B] line-clamp-1">
                            {{ $category->name }}
                        </h3>
                        <span class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{{ $category->products_count }} produk</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="bg-white dark:bg-[#0F1B2E] border-y border-slate-200/80 dark:border-slate-800 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Pilihan Material</span>
                    <h2 class="text-2xl font-bold text-[#17365D] dark:text-white mt-1">Produk Unggulan Berbagai Toko</h2>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#17365D] dark:text-amber-400 hover:text-[#F59E0B] transition">
                    Jelajahi Katalog Lengkap
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-10 text-center text-sm text-slate-500 dark:text-slate-400">
                    Belum ada produk unggulan yang tersedia saat ini.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Daftar Toko Bangunan Terbaru --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Mitra Toko Lokal</span>
                <h2 class="text-2xl font-bold text-[#17365D] dark:text-white mt-1">Toko Bangunan Terbaru</h2>
            </div>
            <a href="{{ route('stores.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#17365D] dark:text-amber-400 hover:text-[#F59E0B] transition">
                Lihat Semua Toko
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        @if ($latestStores->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 p-10 text-center text-sm text-slate-500 dark:text-slate-400">
                Belum ada toko mitra aktif saat ini.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestStores as $store)
                    <x-store-card :store="$store" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Keunggulan Pesan Bangun --}}
    <section class="bg-white dark:bg-[#0F1B2E] border-t border-slate-200/80 dark:border-slate-800 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Mengapa Pesan Bangun?</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#17365D] dark:text-white mt-1">Keunggulan untuk Pelanggan & Toko Lokal</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Dirancang khusus untuk mempermudah pencarian material bangunan tanpa perantara transaksi yang rumit.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-900 p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#17365D] text-[#F59E0B] mb-4">
                        <i data-lucide="scale" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-[#17365D] dark:text-white">Bandingkan Harga dengan Mudah</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Lihat harga per satuan dan status ketersediaan produk dari berbagai toko bangunan lokal dalam satu katalog terpadu.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-900 p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#17365D] text-[#F59E0B] mb-4">
                        <i data-lucide="message-circle" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-[#17365D] dark:text-white">Transaksi Langsung via WhatsApp</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Pemesanan dan konfirmasi ongkos kirim dilakukan langsung dengan pemilik toko melalui WhatsApp tanpa biaya perantara.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-900 p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#17365D] text-[#F59E0B] mb-4">
                        <i data-lucide="shield-check" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-[#17365D] dark:text-white">Dukung Ekonomi Toko Lokal</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Setiap toko yang tampil telah melalui proses persetujuan admin dan mengelola katalog produknya sendiri secara mandiri.
                    </p>
                </div>
            </div>

            <div class="mt-10 rounded-2xl bg-[#17365D] dark:bg-slate-900 dark:border dark:border-slate-800 p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 text-white">
                <div class="space-y-2">
                    <h3 class="text-xl font-bold">Punya Toko Bangunan Lokal?</h3>
                    <p class="text-sm text-slate-300">
                        Daftarkan toko Anda dan jangkau lebih banyak pelanggan melalui WhatsApp.
                        <span class="font-semibold text-[#F59E0B]">Biaya aktivasi toko Rp100.000</span> dan
                        <span class="font-semibold text-[#F59E0B]">langganan Rp150.000/bulan</span>.
                    </p>
                </div>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition shrink-0">
                    Daftar Mitra Toko
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('hero-search-form');
        const scope = document.getElementById('hero-search-scope');

        if (form && scope) {
            scope.addEventListener('change', () => {
                form.action = scope.value === 'stores'
                    ? @json(route('stores.index'))
                    : @json(route('products.index'));
            });
        }
    });
</script>
@endpush
