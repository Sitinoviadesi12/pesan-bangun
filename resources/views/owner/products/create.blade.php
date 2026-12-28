@extends('layouts.dashboard')

@section('title', 'Tambah Produk — Pesan Bangun')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ route('owner.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('owner.products._form', ['product' => null])

            <div class="mt-6 pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('owner.products.index') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-[#17365D] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
@endsection
