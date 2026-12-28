@extends('layouts.dashboard')

@section('title', 'Kategori Produk — Admin Pesan Bangun')
@section('page_title', 'Kelola Kategori Produk')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-2.5 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Tambah Kategori
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5">Jumlah Produk</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#17365D]/10 text-[#17365D]">
                                        <i data-lucide="{{ $category->icon ?: 'package' }}" class="h-4 w-4"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-slate-900 block">{{ $category->name }}</span>
                                        <span class="text-xs text-slate-400">{{ $category->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ $category->description ?: '-' }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#17365D]">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Hapus kategori ini?')">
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
            {{ $categories->links() }}
        </div>
    </div>
@endsection
