@extends('layouts.app')

@section('title', 'Login Mitra & Admin — Pesan Bangun')

@section('content')
    <section class="max-w-md mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-sm">
            <div class="text-center mb-6">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#17365D] text-[#F59E0B] mb-3">
                    <i data-lucide="log-in" class="h-6 w-6"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#17365D] dark:text-white">Masuk ke Pesan Bangun</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Login untuk pemilik toko mitra dan admin platform.</p>
            </div>

            <x-flash-message />

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           placeholder="Masukkan kata sandi"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 px-4 py-2.5 text-sm focus:border-[#17365D] dark:focus:border-[#F59E0B] focus:outline-none">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-600 text-[#17365D]">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#17365D] px-4 py-3 text-sm font-semibold text-white hover:bg-[#1f4575] transition cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800 text-center text-sm text-slate-600 dark:text-slate-300">
                Belum terdaftar sebagai mitra toko?
                <a href="{{ route('register') }}" class="font-semibold text-[#17365D] dark:text-[#F59E0B] hover:text-[#F59E0B]">
                    Daftar Toko Sekarang
                </a>
            </div>
        </div>

        <div class="mt-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 text-xs text-slate-600 dark:text-slate-300 space-y-1.5">
            <p class="font-semibold text-[#17365D] dark:text-white">Panduan Akses Dashboard</p>
            <p>Gunakan email dan kata sandi akun Admin atau Mitra Pemilik Toko yang terdaftar untuk mengelola profil toko dan katalog produk.</p>
        </div>
    </section>
@endsection
