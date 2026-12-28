@extends('layouts.dashboard')

@section('title', 'Produk Saya — Pesan Bangun')
@section('page_title', 'Kelola Produk Toko')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form action="{{ route('owner.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm focus:border-[#17365D] focus:outline-none">
            <select name="kategori" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                Filter
            </button>
        </form>

        <a href="{{ route('owner.products.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-2.5 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition shrink-0">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Tambah Produk
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        @if ($products->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                Belum ada produk ditemukan. Klik <strong>Tambah Produk</strong> untuk menambahkan katalog baru.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Harga & Satuan</th>
                            <th class="px-5 py-3.5">Ketersediaan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-11 w-14 rounded-lg bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center">
                                            <img src="{{ $product->display_image_url }}"
                                                 alt="{{ $product->name }}"
                                                 onerror="this.onerror=null;this.src='{{ $product->fallback_image_url }}';"
                                                 class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <span class="font-semibold text-slate-900 block">{{ $product->name }}</span>
                                            <div class="flex flex-wrap gap-2">
                                                @if ($product->is_featured)
                                                    <span class="text-[11px] font-medium text-[#F59E0B]">Produk Unggulan</span>
                                                @endif
                                                @if ($product->usesReferenceImage())
                                                    <span class="text-[11px] font-medium text-slate-400">Foto Referensi</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $product->category->name }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#17365D]">
                                    @if ($product->price !== null)
                                        {{ $product->formatted_price }} <span class="text-xs font-normal text-slate-500">/ {{ $product->unit }}</span>
                                        @if ($product->is_simulation_price)
                                            <span class="block text-[11px] font-medium text-amber-700">Harga simulasi — perlu konfirmasi toko</span>
                                        @endif
                                    @else
                                        <span class="text-slate-500 font-normal">Belum tersedia</span>
                                        <span class="block text-xs font-normal text-slate-400">Satuan: {{ $product->unit }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $product->stock_status === \App\Models\Product::STOCK_AVAILABLE ? 'bg-emerald-50 text-emerald-700' : ($product->stock_status === \App\Models\Product::STOCK_LIMITED ? 'bg-amber-50 text-amber-700' : ($product->stock_status === \App\Models\Product::STOCK_OUT_OF_STOCK ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700')) }}">
                                        {{ $product->formatted_stock }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('owner.products.edit', $product) }}"
                                           class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('owner.products.destroy', $product) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
