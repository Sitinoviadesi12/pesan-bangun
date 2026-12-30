@extends('layouts.dashboard')

@section('title', 'Langganan Mitra — Admin Pesan Bangun')
@section('page_title', 'Kelola Langganan & Aktivasi Toko')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Total Pemasukan Terverifikasi</span>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Akumulasi aktivasi & langganan</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Menunggu Verifikasi</span>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_count'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Pengajuan dari mitra toko</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Toko Teraktivasi</span>
            <p class="mt-2 text-2xl font-bold text-[#17365D]">{{ $stats['activated_stores'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Sudah melunasi biaya Rp100.000</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Langganan Bulanan Aktif</span>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['active_stores'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Tarif Rp150.000 / bulan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Catat Pembayaran Langsung oleh Admin --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#17365D] mb-1">Catat Pembayaran Langganan</h2>
            <p class="text-xs text-slate-500 mb-5">
                Gunakan form ini jika mitra membayar langsung atau mengonfirmasi pembayaran melalui WhatsApp Admin.
            </p>

            <form action="{{ route('admin.subscriptions.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="admin_store_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Toko Mitra</label>
                    <select id="admin_store_id" name="store_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        <option value="">-- Pilih Toko --</option>
                        @foreach ($stores as $storeItem)
                            <option value="{{ $storeItem->id }}" @selected((string) old('store_id') === (string) $storeItem->id)>
                                {{ $storeItem->name }} ({{ $storeItem->hasPaidActivation() ? 'Sudah Aktivasi' : 'Belum Aktivasi' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin_sub_type" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Pembayaran</label>
                    <select id="admin_sub_type" name="type" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        <option value="{{ \App\Models\StoreSubscription::TYPE_MONTHLY }}" @selected(old('type') === \App\Models\StoreSubscription::TYPE_MONTHLY)>
                            Langganan Bulanan (Rp150.000/bln)
                        </option>
                        <option value="{{ \App\Models\StoreSubscription::TYPE_ACTIVATION }}" @selected(old('type') === \App\Models\StoreSubscription::TYPE_ACTIVATION)>
                            Biaya Aktivasi Toko (Rp100.000)
                        </option>
                        <option value="{{ \App\Models\StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY }}" @selected(old('type') === \App\Models\StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY)>
                            Aktivasi + Bulan Pertama (Rp250.000)
                        </option>
                    </select>
                </div>

                <div>
                    <label for="admin_duration" class="block text-sm font-medium text-slate-700 mb-1.5">Durasi (Bulan)</label>
                    <select id="admin_duration" name="duration_months"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        @foreach ([1, 3, 6, 12] as $monthOpt)
                            <option value="{{ $monthOpt }}" @selected((int) old('duration_months', 1) === $monthOpt)>
                                {{ $monthOpt }} Bulan
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin_payment_method" class="block text-sm font-medium text-slate-700 mb-1.5">Metode Pembayaran</label>
                    <input id="admin_payment_method" name="payment_method" type="text" required
                           value="{{ old('payment_method', 'Konfirmasi WhatsApp Admin') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                </div>

                <div>
                    <label for="admin_notes" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan (opsional)</label>
                    <textarea id="admin_notes" name="notes" rows="2" placeholder="Keterangan pembayaran..."
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#17365D] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                    Catat & Aktifkan Langganan
                </button>
            </form>
        </div>

        {{-- Daftar Seluruh Transaksi / Pengajuan Langganan --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                <form action="{{ route('admin.subscriptions.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko atau kota..."
                           class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#17365D] focus:outline-none">

                    <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="{{ \App\Models\StoreSubscription::STATUS_PENDING }}" @selected($status === \App\Models\StoreSubscription::STATUS_PENDING)>Menunggu Verifikasi</option>
                        <option value="{{ \App\Models\StoreSubscription::STATUS_ACTIVE }}" @selected($status === \App\Models\StoreSubscription::STATUS_ACTIVE)>Aktif / Terverifikasi</option>
                        <option value="{{ \App\Models\StoreSubscription::STATUS_REJECTED }}" @selected($status === \App\Models\StoreSubscription::STATUS_REJECTED)>Ditolak</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 rounded-xl bg-[#17365D] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                            Filter
                        </button>
                        <a href="{{ route('admin.subscriptions.index') }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                @if ($subscriptions->isEmpty())
                    <div class="p-10 text-center text-sm text-slate-500">Belum ada data langganan yang sesuai.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5">Toko</th>
                                    <th class="px-5 py-3.5">Paket & Nominal</th>
                                    <th class="px-5 py-3.5">Masa Aktif</th>
                                    <th class="px-5 py-3.5">Status</th>
                                    <th class="px-5 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($subscriptions as $subscription)
                                    @php
                                        $badgeClass = match($subscription->status) {
                                            \App\Models\StoreSubscription::STATUS_ACTIVE => 'bg-emerald-50 text-emerald-700',
                                            \App\Models\StoreSubscription::STATUS_PENDING => 'bg-amber-50 text-amber-700',
                                            \App\Models\StoreSubscription::STATUS_REJECTED => 'bg-rose-50 text-rose-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-5 py-3.5">
                                            <span class="font-semibold text-slate-900 block">{{ $subscription->store->name }}</span>
                                            <span class="text-xs text-slate-500">{{ $subscription->created_at->format('d/m/Y') }} &bull; {{ $subscription->payment_method ?? '-' }}</span>
                                            @if ($subscription->payment_proof_url)
                                                <a href="{{ $subscription->payment_proof_url }}" target="_blank"
                                                   class="block mt-1 text-[11px] font-medium text-[#17365D] underline">
                                                    Lihat Bukti Bayar
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <span class="font-semibold text-[#17365D] block">{{ $subscription->formatted_amount }}</span>
                                            <span class="text-xs text-slate-600">{{ $subscription->type_label }}</span>
                                            @if ($subscription->duration_months > 0)
                                                <span class="block text-[11px] text-slate-500">Durasi {{ $subscription->duration_months }} bulan</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-xs text-slate-600">
                                            @if ($subscription->starts_at && $subscription->ends_at)
                                                {{ $subscription->starts_at->format('d/m/Y') }} &ndash; {{ $subscription->ends_at->format('d/m/Y') }}
                                            @elseif ($subscription->type === \App\Models\StoreSubscription::TYPE_ACTIVATION)
                                                Aktivasi awal
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
                                                {{ $subscription->status_label }}
                                            </span>
                                            @if ($subscription->notes)
                                                <span class="block mt-1 text-[11px] text-slate-500">{{ $subscription->notes }}</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            @if ($subscription->status === \App\Models\StoreSubscription::STATUS_PENDING)
                                                <div class="inline-flex items-center gap-1.5">
                                                    <form action="{{ route('admin.subscriptions.approve', $subscription) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700 cursor-pointer">
                                                            Verifikasi
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.subscriptions.reject', $subscription) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400">
                                                    {{ $subscription->verifier?->name ?? 'Tercatat' }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($subscriptions->hasPages())
                        <div class="p-4 border-t border-slate-100">
                            {{ $subscriptions->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
