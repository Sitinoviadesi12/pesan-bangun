@extends('layouts.dashboard')

@section('title', 'Edit Kategori — Admin Pesan Bangun')
@section('page_title', 'Edit Kategori: ' . $category->name)

@section('content')
    <div class="max-w-xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
            </div>

            <div>
                <label for="icon" class="block text-sm font-medium text-slate-700 mb-1.5">Ikon Lucide</label>
                <input id="icon" name="icon" type="text" value="{{ old('icon', $category->icon) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-xl bg-[#17365D] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] cursor-pointer">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
@endsection
