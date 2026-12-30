@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — Pesan Bangun')
@section('page_title', 'Dashboard Admin Platform')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Toko Terdaftar</span>
                <i data-lucide="store" class="h-4 w-4 text-[#F59E0B]"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['total_stores'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['approved_stores'] }} aktif • {{ $stats['pending_stores'] }} pending • {{ $stats['inactive_stores'] }} nonaktif</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Produk</span>
                <i data-lucide="package" class="h-4 w-4 text-[#F59E0B]"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['total_products'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Tersebar di seluruh mitra toko</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Kategori Material</span>
                <i data-lucide="tags" class="h-4 w-4 text-[#F59E0B]"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['total_categories'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Kategori produk aktif</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Langganan Mitra Aktif</span>
                <i data-lucide="credit-card" class="h-4 w-4 text-[#F59E0B]"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['active_subscriptions'] }}</p>
            <p class="mt-1 text-xs text-slate-500">
                {{ $stats['pending_subscriptions'] }} tunggu verifikasi &bull; Total Rp {{ number_format($stats['subscription_revenue'], 0, ',', '.') }}
            </p>
            <a href="{{ route('admin.subscriptions.index') }}" class="mt-2 inline-block text-xs font-semibold text-[#17365D] hover:underline">
                Kelola Langganan &rarr;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Antrean Persetujuan Toko --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-base font-bold text-[#17365D]">Pendaftaran Toko Menunggu Persetujuan</h2>
                <a href="{{ route('admin.stores.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-[#17365D] hover:underline">
                    Lihat Semua
                </a>
            </div>

            @if ($pendingStores->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">
                    Tidak ada pendaftaran toko baru yang menunggu persetujuan.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($pendingStores as $store)
                        <div class="rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $store->name }}</p>
                                <p class="text-xs text-slate-500">Pemilik: {{ $store->user->name }} • {{ $store->city }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <form action="{{ route('admin.stores.approve', $store) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 cursor-pointer">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.stores.reject', $store) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Produk Terbaru Terdaftar --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-base font-bold text-[#17365D]">Produk Terbaru di Platform</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#17365D] hover:underline">
                    Semua Produk
                </a>
            </div>

            @if ($latestProducts->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">
                    Belum ada produk terdaftar.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($latestProducts as $product)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 truncate">{{ $product->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $product->store->name }} • {{ $product->category->name }}</p>
                            </div>
                            <span class="font-semibold text-[#17365D] shrink-0">{{ $product->formatted_price }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
