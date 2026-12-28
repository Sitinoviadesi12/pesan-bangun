<footer class="bg-[#17365D] dark:bg-[#08101E] dark:border-t dark:border-slate-800 text-slate-200 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="h-10 w-10 overflow-hidden rounded-xl bg-white/10 shrink-0">
                        <img src="{{ asset('images/brand/pesan-bangun-logo.png') }}" alt="Logo Pesan Bangun" class="h-full w-full object-cover">
                    </div>
                    <div>
                        <span class="block text-lg font-bold text-white">PESAN BANGUN</span>
                        <span class="block text-xs text-slate-300">Platform Katalog Toko Bangunan Lokal</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-300 max-w-md">
                    Menghubungkan toko bangunan lokal dengan calon pelanggan secara mudah dan transparan. Cari material bangunan lalu hubungi pemilik toko langsung melalui WhatsApp.
                </p>
                <div class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-1.5 text-xs text-amber-300">
                    <i data-lucide="map-pin" class="h-4 w-4 shrink-0"></i>
                    <span>Mendukung digitalisasi toko bangunan lokal • Pemesanan langsung via WhatsApp toko</span>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('home') }}" class="hover:text-[#F59E0B] transition">Beranda</a></li>
                    <li><a href="{{ route('stores.index') }}" class="hover:text-[#F59E0B] transition">Toko Bangunan</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-[#F59E0B] transition">Katalog Produk</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[#F59E0B] transition">Tentang Kami</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-[#F59E0B] transition">Daftar Jadi Mitra Toko</a></li>
                </ul>
            </div>

            @php
                $approvedStoresCount = \App\Models\Store::approved()->count();
                $singleApprovedStore = $approvedStoresCount === 1 ? \App\Models\Store::approved()->first() : null;
            @endphp

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Informasi Mitra & Kontak</h3>
                <ul class="space-y-3 text-sm text-slate-300">
                    @if ($singleApprovedStore)
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="store" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <a href="{{ route('stores.show', $singleApprovedStore->slug) }}" class="hover:text-[#F59E0B] transition">
                                Mitra Aktif: {{ $singleApprovedStore->name }}
                            </a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <span>{{ $singleApprovedStore->address }}</span>
                        </li>
                    @elseif ($approvedStoresCount > 1)
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="store" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <a href="{{ route('stores.index') }}" class="hover:text-[#F59E0B] transition">
                                Mitra Aktif: {{ $approvedStoresCount }} Toko Bangunan
                            </a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <span>Tersebar di berbagai wilayah lokal • <a href="{{ route('stores.index') }}" class="underline hover:text-[#F59E0B]">Lihat semua toko</a></span>
                        </li>
                    @else
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="store" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <span>Belum ada mitra aktif saat ini.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                            <span>Pendaftaran toko baru tersedia melalui menu Daftar Jadi Mitra Toko.</span>
                        </li>
                    @endif
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="message-circle" class="h-4 w-4 text-[#F59E0B] mt-0.5 shrink-0"></i>
                        <span>Pemesanan dilakukan melalui WhatsApp toko pada halaman toko/produk.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} Pesan Bangun. Seluruh hak cipta dilindungi.</p>
            <p>Transaksi dilakukan langsung antara pelanggan dan pemilik toko melalui WhatsApp.</p>
        </div>
    </div>
</footer>
