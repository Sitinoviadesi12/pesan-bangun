@extends('layouts.dashboard')

@section('title', 'Langganan Toko — Mitra Pesan Bangun')
@section('page_title', 'Langganan & Aktivasi Toko')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Status Aktivasi Toko</span>
            <p class="mt-2 text-lg font-bold {{ $store->hasPaidActivation() ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ $store->hasPaidActivation() ? 'Sudah Teraktivasi' : 'Belum Aktivasi' }}
            </p>
            <p class="mt-1 text-xs text-slate-500">
                Biaya aktivasi awal: Rp {{ number_format(\App\Models\StoreSubscription::ACTIVATION_FEE, 0, ',', '.') }} (sekali bayar)
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Status Langganan Bulanan</span>
            <p class="mt-2 text-lg font-bold {{ $store->hasActiveSubscription() ? 'text-emerald-600' : 'text-[#17365D]' }}">
                {{ $store->subscription_status_label }}
            </p>
            <p class="mt-1 text-xs text-slate-500">
                @if ($store->subscription_ends_at)
                    Aktif s/d {{ $store->subscription_ends_at->translatedFormat('d M Y') }}
                @else
                    Biaya langganan: Rp {{ number_format(\App\Models\StoreSubscription::MONTHLY_FEE, 0, ',', '.') }} / bulan
                @endif
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <span class="text-xs font-medium text-slate-500">Tarif Kemitraan Pesan Bangun</span>
            <p class="mt-2 text-sm font-semibold text-[#17365D]">
                Aktivasi: Rp100.000 &bull; Bulanan: Rp150.000/bln
            </p>
            <p class="mt-1 text-xs text-slate-500">
                Paket awal (aktivasi + bulan ke-1): Rp250.000
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Pengajuan Pembayaran Langganan --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#17365D] mb-1">Ajukan Pembayaran / Perpanjangan</h2>
            <p class="text-xs text-slate-500 mb-5">
                Lakukan pembayaran melalui <strong>QRIS</strong> sesuai nominal paket lalu unggah bukti pembayaran untuk diverifikasi admin.
            </p>

            @if ($hasPending)
                <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-800">
                    Saat ini masih ada pengajuan pembayaran berstatus <strong>Menunggu Verifikasi</strong> dari toko Anda.
                </div>
            @endif

            <form action="{{ route('owner.subscriptions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="sub-type" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Pembayaran</label>
                    <select id="sub-type" name="type" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        @if (! $store->hasPaidActivation())
                            <option value="{{ \App\Models\StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY }}"
                                    @selected(old('type') === \App\Models\StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY)>
                                Aktivasi Toko + Bulan Pertama (Rp250.000)
                            </option>
                            <option value="{{ \App\Models\StoreSubscription::TYPE_ACTIVATION }}"
                                    @selected(old('type') === \App\Models\StoreSubscription::TYPE_ACTIVATION)>
                                Biaya Aktivasi Toko Saja (Rp100.000)
                            </option>
                        @else
                            <option value="{{ \App\Models\StoreSubscription::TYPE_MONTHLY }}"
                                    @selected(old('type', \App\Models\StoreSubscription::TYPE_MONTHLY) === \App\Models\StoreSubscription::TYPE_MONTHLY)>
                                Perpanjangan Langganan Bulanan (Rp150.000 / bulan)
                            </option>
                        @endif
                    </select>
                </div>

                <div id="duration-wrapper">
                    <label for="sub-duration" class="block text-sm font-medium text-slate-700 mb-1.5">Durasi Langganan (Bulan)</label>
                    <select id="sub-duration" name="duration_months"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                        @foreach ([1, 3, 6, 12] as $monthOpt)
                            <option value="{{ $monthOpt }}" @selected((int) old('duration_months', 1) === $monthOpt)>
                                {{ $monthOpt }} Bulan
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-600">Estimasi Total Tagihan</span>
                    <span id="sub-total-preview" class="text-base font-bold text-[#17365D]">
                        {{ $store->hasPaidActivation() ? 'Rp 150.000' : 'Rp 250.000' }}
                    </span>
                </div>

                @php
                    $qrisImageFile = collect(['qris-pesan-bangun.png', 'qris-pesan-bangun.jpg', 'qris-pesan-bangun.jpeg', 'qris-pesan-bangun.webp'])
                        ->first(fn (string $file): bool => file_exists(public_path('images/brand/'.$file)));
                @endphp

                <input type="hidden" name="payment_method" value="QRIS">

                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-1.5">Metode Pembayaran</span>
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm">
                        <span class="font-semibold text-[#17365D]">QRIS (Scan Kode QR)</span>
                        <span class="rounded-md bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Aktif</span>
                    </div>
                </div>

                {{-- Panel QRIS Asli Pengelola --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center space-y-2.5">
                    @if ($qrisImageFile)
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">
                            Scan QRIS Pembayaran (Simulasi Demo)
                        </span>
                        <div class="mx-auto max-w-[260px] rounded-xl border border-slate-200 p-2 shadow-xs" style="background-color: #ffffff;">
                            <img src="{{ asset('images/brand/'.$qrisImageFile) }}"
                                 alt="QRIS Simulasi Demo Pesan Bangun"
                                 class="w-full h-auto rounded-lg object-contain">
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Scan kode QRIS di atas (contoh simulasi demo) sesuai <strong>Estimasi Total Tagihan</strong>, lalu unggah screenshot bukti pembayaran pada kolom di bawah untuk diverifikasi admin.
                        </p>
                    @else
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">
                            Gambar QRIS Asli Belum Diunggah
                        </span>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Gambar QRIS asli milik pengelola <strong>Pesan Bangun</strong> belum tersedia di sistem. Silakan hubungi/kirimkan gambar QRIS asli pengelola agar dapat di-scan di halaman ini.
                        </p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <label for="payment_proof" class="block text-sm font-semibold text-slate-700 mb-1">
                        Bukti Pembayaran QRIS (Screenshot)
                    </label>
                    <p class="text-[11px] text-slate-500 mb-2">
                        Unggah foto/screenshot bukti pembayaran QRIS yang berhasil agar admin dapat memverifikasi (maks. 3 MB, JPG/PNG/WEBP).
                    </p>
                    <input id="payment_proof" name="payment_proof" type="file" accept="image/*"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#17365D]/10 file:px-3 file:py-2 file:font-semibold file:text-[#17365D]">
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Nama pengirim transfer atau keterangan tambahan..."
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#17365D] focus:outline-none">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#F59E0B] px-4 py-2.5 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition cursor-pointer">
                    Kirim Pengajuan Pembayaran
                </button>
            </form>
        </div>

        {{-- Riwayat Tagihan & Langganan --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-base font-bold text-[#17365D]">Riwayat Tagihan & Langganan Toko</h2>
                <p class="text-xs text-slate-500 mt-0.5">Catatan biaya aktivasi dan perpanjangan langganan bulanan untuk {{ $store->name }}.</p>
            </div>

            @if ($subscriptions->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">
                    Belum ada riwayat pembayaran langganan. Ajukan aktivasi toko atau perpanjangan di formulir sebelah kiri.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Jenis Layanan</th>
                                <th class="px-5 py-3.5">Nominal</th>
                                <th class="px-5 py-3.5">Masa Aktif</th>
                                <th class="px-5 py-3.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($subscriptions as $subscription)
                                @php
                                    $statusBadge = match($subscription->status) {
                                        \App\Models\StoreSubscription::STATUS_ACTIVE => 'bg-emerald-50 text-emerald-700',
                                        \App\Models\StoreSubscription::STATUS_PENDING => 'bg-amber-50 text-amber-700',
                                        \App\Models\StoreSubscription::STATUS_REJECTED => 'bg-rose-50 text-rose-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr>
                                    <td class="px-5 py-3.5 text-xs text-slate-600">
                                        {{ $subscription->created_at->format('d/m/Y') }}
                                        <span class="block text-[11px] text-slate-400">{{ $subscription->payment_method ?? '-' }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-semibold text-slate-900 block">{{ $subscription->type_label }}</span>
                                        @if ($subscription->duration_months > 0)
                                            <span class="text-xs text-slate-500">Durasi: {{ $subscription->duration_months }} bulan</span>
                                        @endif
                                        @if ($subscription->payment_proof_url)
                                            <a href="{{ $subscription->payment_proof_url }}" target="_blank"
                                               class="block mt-1 text-[11px] font-medium text-[#17365D] underline">
                                                Lihat Bukti Pembayaran
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-[#17365D]">
                                        {{ $subscription->formatted_amount }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-600">
                                        @if ($subscription->starts_at && $subscription->ends_at)
                                            {{ $subscription->starts_at->format('d/m/Y') }} &ndash; {{ $subscription->ends_at->format('d/m/Y') }}
                                        @elseif ($subscription->type === \App\Models\StoreSubscription::TYPE_ACTIVATION)
                                            Sekali bayar
                                        @else
                                            Menunggu verifikasi
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-medium {{ $statusBadge }}">
                                            {{ $subscription->status_label }}
                                        </span>
                                        @if ($subscription->notes)
                                            <span class="block mt-1 text-[11px] text-slate-500">{{ $subscription->notes }}</span>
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
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const typeSelect = document.getElementById('sub-type');
        const durationWrapper = document.getElementById('duration-wrapper');
        const durationSelect = document.getElementById('sub-duration');
        const preview = document.getElementById('sub-total-preview');

        const activationFee = {{ \App\Models\StoreSubscription::ACTIVATION_FEE }};
        const monthlyFee = {{ \App\Models\StoreSubscription::MONTHLY_FEE }};

        function updateTotal() {
            if (!typeSelect || !preview) {
                return;
            }
            const type = typeSelect.value;
            const months = durationSelect ? parseInt(durationSelect.value || '1', 10) : 1;
            let total = 0;

            if (type === '{{ \App\Models\StoreSubscription::TYPE_ACTIVATION }}') {
                total = activationFee;
                if (durationWrapper) {
                    durationWrapper.classList.add('hidden');
                }
            } else {
                if (durationWrapper) {
                    durationWrapper.classList.remove('hidden');
                }
                total = type === '{{ \App\Models\StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY }}'
                    ? activationFee + (monthlyFee * months)
                    : monthlyFee * months;
            }

            preview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', updateTotal);
        }
        if (durationSelect) {
            durationSelect.addEventListener('change', updateTotal);
        }
        updateTotal();
    });
</script>
@endpush
