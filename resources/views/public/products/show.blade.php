@extends('layouts.app')

@section('title', $product->name . ' — ' . $product->store->name)

@section('content')
    @php
        $stockBadge = match($product->stock_status) {
            \App\Models\Product::STOCK_AVAILABLE => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800',
            \App\Models\Product::STOCK_LIMITED => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800',
            \App\Models\Product::STOCK_OUT_OF_STOCK => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/70 dark:text-rose-300 dark:border-rose-800',
            default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
        };
        $normalizedPhone = \App\Models\Store::normalizeWhatsappNumber($product->store->whatsapp_number);
        $hasWhatsapp = $normalizedPhone !== null;
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#17365D] dark:hover:text-white">Beranda</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
            <a href="{{ route('products.index') }}" class="hover:text-[#17365D] dark:hover:text-white">Katalog Produk</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="hover:text-[#17365D] dark:hover:text-white">{{ $product->category->name }}</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
            <span class="font-medium text-[#17365D] dark:text-amber-400 truncate">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 sm:p-8 shadow-sm">
            {{-- Foto Produk --}}
            <div class="lg:col-span-5 space-y-3">
                <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 relative">
                    <img src="{{ $product->display_image_url }}"
                         alt="{{ $product->name }}"
                         onerror="this.onerror=null;this.src='{{ $product->fallback_image_url }}';"
                         class="h-full w-full object-cover">
                </div>

                @if ($product->usesReferenceImage())
                    <div class="flex items-start gap-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-[#F8FAFC] dark:bg-slate-800/80 px-3.5 py-2.5 text-xs text-slate-600 dark:text-slate-300">
                        <i data-lucide="info" class="h-4 w-4 text-[#F59E0B] shrink-0 mt-0.5"></i>
                        <span>Gambar di atas merupakan <strong>foto referensi kategori {{ $product->category->name }}</strong>, bukan foto asli produk dari toko.</span>
                    </div>
                @endif
            </div>

            {{-- Informasi Produk & Pemesanan WhatsApp --}}
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}"
                           class="inline-flex items-center rounded-lg bg-[#17365D]/10 dark:bg-white/15 px-3 py-1 text-xs font-semibold text-[#17365D] dark:text-slate-100">
                            {{ $product->category->name }}
                        </a>
                        <span class="inline-flex items-center rounded-lg border px-3 py-1 text-xs font-semibold {{ $stockBadge }}">
                            Status: {{ $product->formatted_stock }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">{{ $product->name }}</h1>

                    <div class="flex flex-wrap items-baseline gap-2 pt-1">
                        @if ($product->price !== null)
                            <span class="text-3xl font-bold text-[#17365D] dark:text-[#F59E0B]">{{ $product->formatted_price }}</span>
                            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">/ {{ $product->unit }}</span>
                        @else
                            <span class="text-xl font-bold text-slate-700 dark:text-slate-200">{{ $product->formatted_price }}</span>
                            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">• Satuan: {{ $product->unit }}</span>
                        @endif
                    </div>

                    @if ($product->price !== null && $product->is_simulation_price)
                        <p class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/60 px-3 py-1.5 text-xs font-medium text-amber-800 dark:text-amber-300">
                            <i data-lucide="info" class="h-3.5 w-3.5 text-amber-600 dark:text-amber-400 shrink-0"></i>
                            <span>Harga simulasi — perlu konfirmasi toko</span>
                        </p>
                    @endif

                    <div class="border-t border-slate-100 dark:border-slate-800 pt-4">
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-1.5">Deskripsi Produk</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $product->description ?: 'Deskripsi produk belum tersedia.' }}
                        </p>
                    </div>

                    {{-- Info Toko Pemilik Produk --}}
                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-800/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-center">
                                @if ($product->store->logo_url)
                                    <img src="{{ $product->store->logo_url }}" alt="{{ $product->store->name }}" class="h-full w-full object-cover">
                                @else
                                    <i data-lucide="building-2" class="h-6 w-6 text-[#17365D] dark:text-slate-200"></i>
                                @endif
                            </div>
                            <div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 block">Dijual oleh toko mitra:</span>
                                <a href="{{ route('stores.show', $product->store->slug) }}" class="text-sm font-bold text-[#17365D] dark:text-white hover:underline">
                                    {{ $product->store->name }}
                                </a>
                                <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $product->store->address }}</span>
                                @if ($product->store->hasGoogleMaps())
                                    <a href="{{ $product->store->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                       class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-[#17365D] dark:text-amber-400 hover:text-[#F59E0B] transition">
                                        <i data-lucide="map-pinned" class="h-3.5 w-3.5"></i>
                                        Lihat Lokasi di Google Maps
                                    </a>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('stores.show', $product->store->slug) }}"
                           class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#17365D] dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs font-semibold text-[#17365D] dark:text-slate-100 hover:bg-[#17365D] hover:text-white transition shrink-0">
                            Kunjungi Toko
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- Form Jumlah Pembelian & Tombol Pesan via WhatsApp --}}
                <div class="border-t border-slate-200 dark:border-slate-800 pt-6 space-y-4">
                    @if ($product->stock_quantity !== null && $product->stock_status !== \App\Models\Product::STOCK_OUT_OF_STOCK)
                        <div class="flex items-center justify-between text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2">
                            <span>Ketersediaan stok tercatat</span>
                            <span class="font-semibold text-slate-900 dark:text-white">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                        <div class="sm:col-span-4">
                            <label for="order-quantity" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Jumlah Pembelian ({{ $product->unit }})
                            </label>
                            <div class="flex items-center rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden">
                                <button type="button" id="qty-minus" aria-label="Kurangi jumlah"
                                        class="px-3.5 py-2.5 text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 font-bold cursor-pointer">-</button>
                                <input type="number" id="order-quantity" value="1" min="1" max="10000"
                                       class="w-full text-center text-sm font-semibold text-slate-900 dark:text-white bg-transparent py-2.5 focus:outline-none">
                                <button type="button" id="qty-plus" aria-label="Tambah jumlah"
                                        class="px-3.5 py-2.5 text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 font-bold cursor-pointer">+</button>
                            </div>
                        </div>

                        <div class="sm:col-span-8">
                            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 mb-1.5">
                                <span>Estimasi Total Harga</span>
                                <span id="order-subtotal" class="text-sm font-bold text-[#17365D] dark:text-[#F59E0B]">
                                    {{ $product->price !== null ? $product->formatted_price : 'Belum tersedia' }}
                                </span>
                            </div>

                            @if ($hasWhatsapp)
                                <a id="whatsapp-order-btn"
                                   href="{{ $product->buildWhatsappOrderUrl(1) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                                    <i data-lucide="message-circle" class="h-5 w-5"></i>
                                    Pesan via WhatsApp
                                </a>
                            @else
                                <button type="button" disabled aria-disabled="true"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-200 dark:bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 cursor-not-allowed">
                                    <i data-lucide="message-circle-off" class="h-5 w-5"></i>
                                    Pesan via WhatsApp
                                </button>
                            @endif
                        </div>
                    </div>

                    @if ($hasWhatsapp)
                        <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                            <i data-lucide="info" class="h-3.5 w-3.5 text-[#F59E0B] shrink-0"></i>
                            <span>Pesan otomatis akan diarahkan ke WhatsApp <strong class="dark:text-slate-200">{{ $product->store->name }}</strong> ({{ $normalizedPhone }}) untuk konfirmasi stok & pengiriman.</span>
                        </p>
                    @else
                        <div class="rounded-xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/60 px-4 py-3 text-xs text-amber-800 dark:text-amber-300 flex items-start gap-2">
                            <i data-lucide="alert-circle" class="h-4 w-4 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5"></i>
                            <span><strong>Kontak WhatsApp belum tersedia</strong> untuk {{ $product->store->name }}. Tombol pemesanan WhatsApp akan aktif setelah pemilik toko melengkapi nomor WhatsApp pada profil toko.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Produk Terkait --}}
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-14">
                <h2 class="text-xl font-bold text-[#17365D] dark:text-white mb-6">Material Lainnya dari Mitra Toko</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const qtyInput = document.getElementById('order-quantity');
        const minusBtn = document.getElementById('qty-minus');
        const plusBtn = document.getElementById('qty-plus');
        const subtotalEl = document.getElementById('order-subtotal');
        const waBtn = document.getElementById('whatsapp-order-btn');

        if (!qtyInput) return;

        const hasPrice = {{ $product->price !== null ? 'true' : 'false' }};
        const isSimulationPrice = {{ $product->is_simulation_price ? 'true' : 'false' }};
        const unitPrice = {{ (int) ($product->price ?? 0) }};
        const productName = @json($product->name);
        const unitName = @json($product->unit);
        const storeName = @json($product->store->name);
        const waPhone = @json($normalizedPhone);
        const formattedUnitPrice = @json($product->formatted_price);

        const formatRupiah = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');

        const updateOrderLink = () => {
            let qty = parseInt(qtyInput.value, 10);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
                qtyInput.value = 1;
            }

            if (subtotalEl) {
                subtotalEl.textContent = hasPrice ? formatRupiah(unitPrice * qty) : 'Belum tersedia';
            }

            @if ($hasWhatsapp)
                if (!waBtn || !waPhone) return;

                const priceLine = hasPrice
                    ? (isSimulationPrice
                        ? `- Harga Simulasi: ${formattedUnitPrice} / ${unitName} (perlu konfirmasi toko)`
                        : `- Harga: ${formattedUnitPrice} / ${unitName}`)
                    : '- Harga: Belum tersedia (mohon konfirmasi harga)';

                const lines = [
                    `Halo *${storeName}*, saya tertarik memesan produk dari *Pesan Bangun*:`,
                    '',
                    `- Produk: ${productName}`,
                    priceLine,
                    `- Satuan: ${unitName}`,
                    `- Jumlah Pembelian: ${qty} ${unitName}`,
                ];

                if (hasPrice) {
                    lines.push(`- Estimasi Total: ${formatRupiah(unitPrice * qty)}`);
                }

                lines.push('');
                lines.push('Mohon informasi ketersediaan stok dan cara pemesanannya. Terima kasih.');

                waBtn.href = `https://wa.me/${waPhone}?text=${encodeURIComponent(lines.join('\n'))}`;
            @endif
        };

        qtyInput.addEventListener('input', updateOrderLink);
        minusBtn?.addEventListener('click', () => {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
            updateOrderLink();
        });
        plusBtn?.addEventListener('click', () => {
            qtyInput.value = (parseInt(qtyInput.value, 10) || 1) + 1;
            updateOrderLink();
        });
    });
</script>
@endpush
