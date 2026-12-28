@extends('layouts.app')

@section('title', 'Daftar Toko Bangunan — Pesan Bangun')

@section('content')
    <section class="bg-white dark:bg-[#0F1B2E] border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Mitra Toko Terverifikasi</span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#17365D] dark:text-white mt-1">Daftar Toko Bangunan Lokal</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Pilih toko bangunan terdekat dan telusuri katalog material yang tersedia.</p>
                </div>

                <form action="{{ route('stores.index') }}" method="GET" class="w-full md:w-96 flex gap-2">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko atau lokasi..."
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 pl-10 pr-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:bg-white dark:focus:bg-slate-900 focus:outline-none">
                    </div>
                    <button type="submit"
                            class="rounded-xl bg-[#17365D] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($search !== '')
            <div class="mb-6 flex items-center justify-between rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-4 py-3 text-sm">
                <span>Menampilkan hasil pencarian toko untuk: <strong class="text-[#17365D] dark:text-[#F59E0B]">"{{ $search }}"</strong> ({{ $stores->total() }} toko)</span>
                <a href="{{ route('stores.index') }}" class="text-xs font-semibold text-[#17365D] dark:text-amber-400 hover:underline">Reset</a>
            </div>
        @endif

        @if ($stores->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 p-12 text-center">
                <i data-lucide="store" class="h-10 w-10 text-slate-400 mx-auto mb-3"></i>
                <h2 class="text-base font-semibold text-slate-800 dark:text-white">Toko tidak ditemukan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Coba gunakan kata kunci nama toko atau kota lain.</p>
                <a href="{{ route('stores.index') }}" class="mt-4 inline-flex items-center rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white">
                    Tampilkan Semua Toko
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($stores as $store)
                    <x-store-card :store="$store" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $stores->links() }}
            </div>
        @endif
    </section>
@endsection
