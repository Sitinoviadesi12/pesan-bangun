@extends('layouts.dashboard')

@section('title', 'Kelola Toko — Admin Pesan Bangun')
@section('page_title', 'Kelola Data Toko Bangunan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.stores.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko atau kota..."
                   class="w-full sm:w-72 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm focus:border-[#17365D] focus:outline-none">
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending" @selected($status === 'pending')>Menunggu Persetujuan</option>
                <option value="approved" @selected($status === 'approved')>Aktif / Disetujui</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
            <button type="submit" class="rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        @if ($stores->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">Tidak ada toko yang sesuai filter.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Toko & Pemilik</th>
                            <th class="px-5 py-3.5">Kota & WA</th>
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5">Status & Langganan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($stores as $store)
                            @php
                                $badgeClass = match($store->status) {
                                    \App\Models\Store::STATUS_APPROVED => 'bg-emerald-50 text-emerald-700',
                                    \App\Models\Store::STATUS_PENDING => 'bg-amber-50 text-amber-700',
                                    \App\Models\Store::STATUS_INACTIVE => 'bg-slate-100 text-slate-700',
                                    default => 'bg-rose-50 text-rose-700',
                                };
                            @endphp
                            <tr>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-slate-900 block">{{ $store->name }}</span>
                                    <span class="text-xs text-slate-500">{{ $store->user->name }} ({{ $store->user->email }})</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    <span class="block font-medium text-slate-800">{{ $store->city }}</span>
                                    <span>{{ $store->formatted_whatsapp }}</span>
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-[#17365D]">{{ $store->products_count }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
                                        {{ $store->status_label }}
                                    </span>
                                    <span class="block mt-1 text-[11px] text-slate-500">
                                        Aktivasi: {{ $store->hasPaidActivation() ? 'Lunas' : 'Belum' }} &bull;
                                        Langganan: {{ $store->subscription_status_label }}
                                        @if ($store->subscription_ends_at)
                                            (s/d {{ $store->subscription_ends_at->format('d/m/Y') }})
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex flex-wrap justify-end items-center gap-1.5">
                                        @if ($store->status === \App\Models\Store::STATUS_PENDING)
                                            <form action="{{ route('admin.stores.approve', $store) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700 cursor-pointer">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.stores.reject', $store) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                    Tolak
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.stores.toggle', $store) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                                                    {{ $store->status === \App\Models\Store::STATUS_APPROVED ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.stores.edit', $store) }}"
                                           class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-[#17365D] hover:bg-slate-50">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.stores.destroy', $store) }}" method="POST"
                                              onsubmit="return confirm('Hapus toko ini beserta seluruh produknya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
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
                {{ $stores->links() }}
            </div>
        @endif
    </div>
@endsection
