@extends('layouts.app')

@section('title', 'Tentang Kami — Pesan Bangun')

@section('content')
    <section class="bg-[#17365D] text-white py-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-medium text-[#F59E0B]">
                Proyek Technopreneurship
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold">Tentang Pesan Bangun</h1>
            <p class="text-base text-slate-200 max-w-3xl mx-auto leading-relaxed">
                Platform katalog online multi-toko yang dirancang untuk menjembatani toko bangunan lokal dengan masyarakat sekitar melalui pemesanan praktis berbasis WhatsApp.
            </p>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-sm space-y-4">
            <h2 class="text-xl font-bold text-[#17365D] dark:text-white">Apa itu Pesan Bangun?</h2>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                <strong>Pesan Bangun</strong> adalah marketplace katalog material bangunan lokal. Berbeda dengan marketplace transaksi online pada umumnya, Pesan Bangun berfokus pada keterbukaan informasi produk dan kemudahan komunikasi langsung antara pelanggan dan pemilik toko bangunan melalui WhatsApp.
            </p>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                Setiap mitra toko bangunan memiliki halaman toko dan katalognya masing-masing untuk menampilkan produk, harga per satuan, serta status ketersediaan barang secara mandiri.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#17365D] text-[#F59E0B]">
                    <i data-lucide="target" class="h-5 w-5"></i>
                </div>
                <h3 class="text-lg font-bold text-[#17365D] dark:text-white">Tujuan Pengembangan</h3>
                <ul class="space-y-2.5 text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="h-4 w-4 text-emerald-600 mt-0.5 shrink-0"></i>
                        <span>Membantu digitalisasi toko bangunan lokal dengan alur yang sederhana dan mudah digunakan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="h-4 w-4 text-emerald-600 mt-0.5 shrink-0"></i>
                        <span>Memudahkan calon pelanggan menemukan ketersediaan material bangunan dan membandingkan harga sebelum datang ke toko.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="h-4 w-4 text-emerald-600 mt-0.5 shrink-0"></i>
                        <span>Menghilangkan hambatan sistem pembayaran rumit dengan memanfaatkan WhatsApp sebagai jalur konfirmasi pesanan.</span>
                    </li>
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F59E0B] text-[#17365D]">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>
                <h3 class="text-lg font-bold text-[#17365D] dark:text-white">Manfaat bagi Mitra & Pelanggan</h3>
                <ul class="space-y-2.5 text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="h-4 w-4 text-emerald-600 mt-0.5 shrink-0"></i>
                        <span><strong>Bagi Toko Bangunan:</strong> Mendapat halaman katalog online profesional dan menerima pesanan terstruktur langsung di WhatsApp pribadi toko.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="h-4 w-4 text-emerald-600 mt-0.5 shrink-0"></i>
                        <span><strong>Bagi Pelanggan:</strong> Hemat waktu mencari material bangunan, bebas membandingkan harga antar toko, dan dapat bernegosiasi pengiriman langsung dengan toko.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Skema Kemitraan Toko</span>
                    <h2 class="text-xl font-bold text-[#17365D] dark:text-white mt-0.5">Biaya Aktivasi & Langganan Mitra</h2>
                </div>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-2.5 text-xs font-semibold text-[#17365D] hover:bg-[#fbbf24] transition shrink-0">
                    Daftar Jadi Mitra
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-[#F8FAFC] dark:bg-slate-800/70 p-5">
                    <span class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Sekali Bayar di Awal</span>
                    <p class="mt-1 text-lg font-bold text-[#17365D] dark:text-white">Biaya Aktivasi Toko</p>
                    <p class="mt-2 text-2xl font-bold text-[#F59E0B]">Rp100.000</p>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Mencakup verifikasi data toko, aktivasi akun dashboard mitra, dan pembuatan halaman profil toko beserta tautan katalog.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-[#F8FAFC] dark:bg-slate-800/70 p-5">
                    <span class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Biaya Operasional Bulanan</span>
                    <p class="mt-1 text-lg font-bold text-[#17365D] dark:text-white">Langganan Mitra Toko</p>
                    <p class="mt-2 text-2xl font-bold text-[#F59E0B]">Rp150.000 <span class="text-sm font-medium text-slate-500 dark:text-slate-400">/ bulan</span></p>
                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Penayangan katalog produk aktif, pengelolaan stok & harga mandiri dari dashboard mitra, serta integrasi pesan langsung WhatsApp toko.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
