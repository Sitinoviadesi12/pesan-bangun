@extends('layouts.dashboard')

@section('title', 'Seluruh Produk — Admin Pesan Bangun')
@section('page_title', 'Seluruh Produk Terdaftar')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari produk atau toko..."
                   class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#17365D] focus:outline-none">

            <select name="kategori" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="toko" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">Semua Toko</option>
                @foreach ($stores as $store)
                    <option value="{{ $store->id }}" @selected((string) $selectedStore === (string) $store->id)>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        @if ($products->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">Tidak ada produk ditemukan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5">Toko</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Harga</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $product->name }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $product->store->name }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $product->category->name }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#17365D]">
                                    @if ($product->price !== null)
                                        {{ $product->formatted_price }} / {{ $product->unit }}
                                    @else
                                        <span class="text-slate-500 font-normal">Belum tersedia</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs">{{ $product->formatted_stock }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Hapus produk ini dari platform?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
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
