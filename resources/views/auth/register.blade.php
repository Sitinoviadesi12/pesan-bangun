@extends('layouts.app')

@section('title', 'Daftar Mitra Toko Bangunan — Pesan Bangun')

@section('content')
    <section class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#F59E0B]">Kemitraan Toko Lokal</span>
                <h1 class="text-2xl font-bold text-[#17365D] dark:text-white mt-1">Pendaftaran Mitra Toko Bangunan</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lengkapi data akun pemilik dan profil toko Anda. Toko akan tampil di halaman publik setelah disetujui admin.</p>

                <div class="mt-4 rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50 dark:bg-amber-500/10 p-4 text-xs sm:text-sm text-slate-700 dark:text-slate-200 space-y-1">
                    <p class="font-semibold text-[#17365D] dark:text-amber-300">Informasi Biaya Kemitraan:</p>
                    <p>&bull; <strong>Biaya Aktivasi Toko:</strong> Rp100.000 (sekali bayar saat aktivasi awal)</p>
                    <p>&bull; <strong>Biaya Langganan Bulanan:</strong> Rp150.000 / bulan (dapat diajukan &amp; diverifikasi lewat menu Langganan setelah login)</p>
                </div>
            </div>

            <x-flash-message />

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-6">
                @csrf

                <div class="space-y-4">
                    <h2 class="text-sm font-bold text-[#17365D] dark:text-amber-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800 pb-2">1. Data Pemilik Toko</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nomor Telepon Pemilik</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required placeholder="081234567890"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email Login</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="toko@email.com"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                            <input id="password" name="password" type="password" required minlength="8"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Konfirmasi Kata Sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="text-sm font-bold text-[#17365D] dark:text-amber-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800 pb-2">2. Profil Toko Bangunan</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="store_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Toko Bangunan</label>
                            <input id="store_name" name="store_name" type="text" value="{{ old('store_name') }}" required placeholder="Contoh: TB Maju Jaya"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Kota / Kabupaten</label>
                            <input id="city" name="city" type="text" value="{{ old('city') }}" required placeholder="Contoh: Kabupaten Tegal, Jawa Tengah"
                                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nomor WhatsApp Toko (opsional, untuk terima pesanan)</label>
                        <input id="whatsapp_number" name="whatsapp_number" type="text" value="{{ old('whatsapp_number') }}" placeholder="081234567890"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Alamat Lengkap Toko</label>
                        <textarea id="address" name="address" rows="2" required
                                  class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label for="google_maps_url" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Link Google Maps Toko (opsional)</label>
                        <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url') }}" placeholder="https://maps.google.com/..."
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Deskripsi Singkat Toko</label>
                        <textarea id="description" name="description" rows="3" placeholder="Jelaskan keunggulan atau produk utama toko Anda..."
                                  class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">{{ old('description') }}</textarea>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-semibold text-[#17365D] hover:bg-[#fbbf24] transition cursor-pointer">
                    Daftarkan Toko Mitra
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800 text-center text-sm text-slate-600 dark:text-slate-300">
                Sudah memiliki akun mitra?
                <a href="{{ route('login') }}" class="font-semibold text-[#17365D] dark:text-[#F59E0B] hover:underline">Masuk di sini</a>
            </div>
        </div>
    </section>
@endsection
