@extends('layouts.dashboard')

@section('title', 'Profil Toko — Pesan Bangun')
@section('page_title', 'Kelola Profil Toko')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ route('owner.store.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Toko Bangunan</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $store->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700 mb-1.5">Kota / Kabupaten</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $store->city) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="whatsapp_number" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp Toko</label>
                <input id="whatsapp_number" name="whatsapp_number" type="text" value="{{ old('whatsapp_number', $store->whatsapp_number) }}"
                       placeholder="Contoh: 081234567890 atau 6281234567890"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Nomor akan otomatis diformat menjadi nomor internasional (62...). Jika dikosongkan, tombol WhatsApp pelanggan akan dinonaktifkan.</p>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Lengkap Toko</label>
                <textarea id="address" name="address" rows="2" required
                          class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('address', $store->address) }}</textarea>
            </div>

            <div>
                <label for="google_maps_url" class="block text-sm font-medium text-slate-700 mb-1.5">Link Google Maps Toko (opsional)</label>
                <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url', $store->google_maps_url) }}"
                       placeholder="https://maps.google.com/... atau https://share.google/..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Pelanggan dapat membuka lokasi toko Anda langsung di Google Maps.</p>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Toko</label>
                <textarea id="description" name="description" rows="4" placeholder="Jelaskan jenis material utama, jam operasional, atau layanan pengiriman toko Anda..."
                          class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('description', $store->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div class="space-y-3">
                    <label for="logo" class="block text-sm font-medium text-slate-700">Foto Profil / Logo Toko (JPG/PNG/WEBP, maks 2MB)</label>
                    @if ($store->logo_url)
                        <div class="flex items-center gap-3">
                            <img src="{{ $store->logo_url }}" alt="Logo saat ini" class="h-20 w-20 rounded-xl border border-slate-200 object-cover">
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>Hapus logo saat ini</span>
                            </label>
                        </div>
                    @else
                        <div class="flex h-20 w-full items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-xs text-slate-500">
                            Foto profil toko belum tersedia
                        </div>
                    @endif
                    <input id="logo" name="logo" type="file" accept="image/*"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#17365D]/10 file:px-3 file:py-2 file:font-semibold file:text-[#17365D]">
                </div>

                <div class="space-y-3">
                    <label for="photo" class="block text-sm font-medium text-slate-700">Foto Depan / Banner Toko (maks 3MB)</label>
                    @if ($store->photo_url)
                        <div class="space-y-2">
                            <img src="{{ $store->photo_url }}" alt="Foto toko saat ini" class="h-24 w-full rounded-xl border border-slate-200 object-cover">
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>Hapus foto toko saat ini</span>
                            </label>
                        </div>
                    @else
                        <div class="flex h-20 w-full items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-xs text-slate-500">
                            Foto depan toko belum tersedia
                        </div>
                    @endif
                    <input id="photo" name="photo" type="file" accept="image/*"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#17365D]/10 file:px-3 file:py-2 file:font-semibold file:text-[#17365D]">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#17365D] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
@endsection
