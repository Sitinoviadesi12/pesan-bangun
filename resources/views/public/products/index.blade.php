@extends('layouts.app')

@section('title', 'Katalog Produk Material Bangunan — Pesan Bangun')

@section('content')
    <section class="bg-white dark:bg-[#0F1B2E] border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Seluruh Toko Aktif</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#17365D] dark:text-white mt-1">Katalog Produk Bangunan</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Cari, filter berdasarkan kategori atau toko, lalu pesan langsung ke WhatsApp toko terkait.</p>

            <form action="{{ route('products.index') }}" method="GET"
                  class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-900 p-4">
                <div class="lg:col-span-4 relative">
                    <i data-lucide="search" class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk atau toko..."
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 pl-10 pr-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                </div>

                <div class="lg:col-span-3">
                    <select name="kategori" aria-label="Filter kategori"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <select name="toko" aria-label="Filter toko"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        <option value="">Semua Toko</option>
                        @foreach ($stores as $storeOption)
                            <option value="{{ $storeOption->slug }}" @selected($selectedStore === $storeOption->slug)>
                                {{ $storeOption->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex gap-2">
                    <select name="urutkan" aria-label="Urutkan produk"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 px-3 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="termurah" @selected($sort === 'termurah')>Termurah</option>
                        <option value="termahal" @selected($sort === 'termahal')>Termahal</option>
                    </select>
                    <button type="submit"
                            class="rounded-xl bg-[#17365D] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer shrink-0">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6 text-sm text-slate-600 dark:text-slate-300">
            <span>Menampilkan <strong class="text-[#17365D] dark:text-[#F59E0B]">{{ $products->total() }}</strong> produk material bangunan</span>
            @if ($search !== '' || $selectedCategory !== '' || $selectedStore !== '' || $sort !== 'terbaru')
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#17365D] dark:text-amber-400 hover:underline">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    Reset Semua Filter
                </a>
            @endif
        </div>

        @if ($products->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 p-12 text-center">
                <i data-lucide="search-x" class="h-10 w-10 text-slate-400 mx-auto mb-3"></i>
                <h2 class="text-base font-semibold text-slate-800 dark:text-white">Produk tidak ditemukan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ubah filter kategori, toko, atau kata kunci pencarian Anda.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-flex items-center rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white">
                    Lihat Semua Produk
                </a>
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
