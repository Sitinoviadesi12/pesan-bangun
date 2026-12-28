@extends('layouts.dashboard')

@section('title', 'Dashboard Pemilik Toko — Pesan Bangun')
@section('page_title', 'Dashboard Pemilik Toko')

@section('content')
    @if ($store)
        @php
            $statusAlert = match($store->status) {
                \App\Models\Store::STATUS_APPROVED => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'Toko Anda telah disetujui dan tampil di halaman publik Pesan Bangun.'],
                \App\Models\Store::STATUS_PENDING => ['bg-amber-50 border-amber-200 text-amber-800', 'Pendaftaran toko Anda sedang menunggu persetujuan admin sebelum tampil di halaman publik.'],
                \App\Models\Store::STATUS_INACTIVE => ['bg-slate-100 border-slate-300 text-slate-700', 'Toko Anda saat ini dinonaktifkan sementara oleh admin.'],
                default => ['bg-rose-50 border-rose-200 text-rose-800', 'Pendaftaran toko ditolak. Silakan perbarui profil toko atau hubungi admin.'],
            };

            $pendingTasks = [];
            if (! $store->hasWhatsapp()) {
                $pendingTasks[] = 'Nomor WhatsApp toko belum diisi (tombol Pesan via WhatsApp masih nonaktif).';
            }
            if (! $store->photo_path) {
                $pendingTasks[] = 'Foto depan toko belum diunggah.';
            }
            if (! $store->logo_path) {
                $pendingTasks[] = 'Logo / foto profil toko belum diunggah.';
            }
            if (! $store->description) {
                $pendingTasks[] = 'Deskripsi toko belum diisi.';
            }
            if ($stats['missing_price_products'] > 0) {
                $pendingTasks[] = $stats['missing_price_products'].' produk belum memiliki harga dari pemilik toko.';
            }
            if (($stats['simulation_price_products'] ?? 0) > 0) {
                $pendingTasks[] = $stats['simulation_price_products'].' produk masih menggunakan harga simulasi demo (perlu konfirmasi harga resmi toko).';
            }
        @endphp

        <div class="mb-6 rounded-xl border px-4 py-3.5 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $statusAlert[0] }}">
            <div class="flex items-center gap-2.5">
                <i data-lucide="info" class="h-5 w-5 shrink-0"></i>
                <div>
                    <span class="font-semibold">{{ $store->name }}</span> — {{ $statusAlert[1] }}
                </div>
            </div>
            @if ($store->status === \App\Models\Store::STATUS_APPROVED)
                <a href="{{ route('stores.show', $store->slug) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold underline shrink-0">
                    Lihat Halaman Toko
                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                </a>
            @endif
        </div>

        @if (! empty($pendingTasks))
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                <div class="flex items-center gap-2 font-semibold mb-2">
                    <i data-lucide="clipboard-list" class="h-4 w-4 text-[#F59E0B]"></i>
                    <span>Kelengkapan Data yang Masih Diperlukan dari Pemilik Toko</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm text-amber-800">
                    @foreach ($pendingTasks as $task)
                        <li>{{ $task }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Total Produk</span>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['total_products'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Stok Tersedia</span>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['available_products'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Stok Terbatas</span>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['limited_products'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Stok Habis / Belum Diisi</span>
            <p class="mt-2 text-2xl font-bold text-slate-700">{{ $stats['out_of_stock_products'] + $stats['unconfirmed_products'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-base font-bold text-[#17365D]">Produk Terbaru Anda</h2>
                <a href="{{ route('owner.products.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-[#F59E0B] px-3.5 py-2 text-xs font-semibold text-[#17365D] hover:bg-[#fbbf24] transition">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Produk
                </a>
            </div>

            @if ($recentProducts->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">
                    Belum ada produk yang diunggah. Mulai tambahkan produk pertama Anda.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                            <tr>
                                <th class="py-3 pr-4">Produk</th>
                                <th class="py-3 pr-4">Kategori</th>
                                <th class="py-3 pr-4">Harga</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentProducts as $product)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-slate-900">{{ $product->name }}</td>
                                    <td class="py-3 pr-4 text-slate-600">{{ $product->category->name }}</td>
                                    <td class="py-3 pr-4 font-semibold text-[#17365D]">
                                        @if ($product->price !== null)
                                            {{ $product->formatted_price }} / {{ $product->unit }}
                                            @if ($product->is_simulation_price)
                                                <span class="block text-[11px] font-medium text-amber-700">Harga simulasi</span>
                                            @endif
                                        @else
                                            <span class="text-slate-500 font-normal">Belum tersedia</span>
                                        @endif
                                    </td>
                                    <td class="py-3">{{ $product->formatted_stock }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                    <a href="{{ route('owner.products.index') }}" class="text-xs font-semibold text-[#17365D] hover:underline">
                        Kelola Semua Produk →
                    </a>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-[#17365D]">Ringkasan Profil Toko</h2>
            @if ($store)
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs text-slate-500 block">Nama Toko</span>
                        <span class="font-semibold text-slate-900">{{ $store->name }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">WhatsApp Pesanan</span>
                        <span class="font-semibold {{ $store->hasWhatsapp() ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $store->formatted_whatsapp }}
                        </span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Alamat Toko</span>
                        <span class="text-slate-700 text-xs leading-relaxed">{{ $store->address }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Status</span>
                        <span class="font-medium text-[#17365D]">{{ $store->status_label }}</span>
                    </div>
                </div>
                <a href="{{ route('owner.store.edit') }}"
                   class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#17365D] px-4 py-2.5 text-xs font-semibold text-[#17365D] hover:bg-[#17365D] hover:text-white transition">
                    <i data-lucide="settings" class="h-4 w-4"></i>
                    Edit Profil & Nomor WhatsApp
                </a>
            @endif
        </div>
    </div>
@endsection
