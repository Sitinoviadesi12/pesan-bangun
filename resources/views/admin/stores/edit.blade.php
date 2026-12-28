@extends('layouts.dashboard')

@section('title', 'Edit Toko — Admin Pesan Bangun')
@section('page_title', 'Edit Data Toko: ' . $store->name)

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.stores.update', $store) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Toko</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $store->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700 mb-1.5">Kota / Kabupaten</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $store->city) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="whatsapp_number" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp (opsional)</label>
                    <input id="whatsapp_number" name="whatsapp_number" type="text" value="{{ old('whatsapp_number', $store->whatsapp_number) }}"
                           placeholder="Kosongkan jika belum tersedia"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Toko</label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        <option value="{{ \App\Models\Store::STATUS_PENDING }}" @selected(old('status', $store->status) === \App\Models\Store::STATUS_PENDING)>Menunggu Persetujuan</option>
                        <option value="{{ \App\Models\Store::STATUS_APPROVED }}" @selected(old('status', $store->status) === \App\Models\Store::STATUS_APPROVED)>Aktif / Disetujui</option>
                        <option value="{{ \App\Models\Store::STATUS_INACTIVE }}" @selected(old('status', $store->status) === \App\Models\Store::STATUS_INACTIVE)>Nonaktif</option>
                        <option value="{{ \App\Models\Store::STATUS_REJECTED }}" @selected(old('status', $store->status) === \App\Models\Store::STATUS_REJECTED)>Ditolak</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Toko</label>
                <textarea id="address" name="address" rows="2" required
                          class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('address', $store->address) }}</textarea>
            </div>

            <div>
                <label for="google_maps_url" class="block text-sm font-medium text-slate-700 mb-1.5">Link Google Maps Toko (opsional)</label>
                <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url', $store->google_maps_url) }}"
                       placeholder="https://maps.google.com/... atau https://share.google/..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Toko</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('description', $store->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.stores.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-xl bg-[#17365D] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
