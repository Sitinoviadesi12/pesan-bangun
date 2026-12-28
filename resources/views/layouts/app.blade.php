<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pesan Bangun — Marketplace Katalog Toko Bangunan Lokal')</title>
    <meta name="description" content="@yield('meta_description', 'Pesan Bangun menghubungkan toko bangunan lokal dengan pelanggan. Bandingkan harga material dan pesan langsung via WhatsApp.')">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/pesan-bangun-logo.png') }}">
    <script>
        (() => {
            if (localStorage.getItem('pesan_bangun_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-slate-800 dark:bg-[#0B1322] dark:text-slate-100 antialiased">
    <x-navbar />

    <main class="flex-1">
        @if (session('success') || session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <x-flash-message />
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
