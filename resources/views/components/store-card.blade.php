@props(['store'])

<article class="flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md dark:border-slate-800 dark:bg-slate-900 transition duration-200">
    <div class="relative aspect-[4/3] bg-[#17365D] overflow-hidden flex items-center justify-center p-2">
        @if ($store->photo_url)
            <img src="{{ $store->photo_url }}" alt="" aria-hidden="true"
                 class="absolute inset-0 h-full w-full object-cover blur-lg scale-110 brightness-75 select-none pointer-events-none">
            <img src="{{ $store->photo_url }}"
                 alt="Foto {{ $store->name }}"
                 class="relative z-10 max-h-full max-w-full h-full w-full object-contain rounded-lg">
        @else
            <div class="flex h-full w-full flex-col items-center justify-center bg-[#17365D] px-4 text-center text-white/80">
                <i data-lucide="image-off" class="h-8 w-8 text-[#F59E0B] mb-1.5"></i>
                <span class="text-xs font-medium">Foto toko belum tersedia</span>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5 pt-0">
        <div class="-mt-8 mb-3 flex items-end justify-between gap-3 relative z-10">
            <div class="h-16 w-16 overflow-hidden rounded-xl border-2 border-white dark:border-slate-900 bg-white dark:bg-slate-800 shadow-sm shrink-0 flex items-center justify-center">
                @if ($store->logo_url)
                    <img src="{{ $store->logo_url }}" alt="Logo {{ $store->name }}" class="h-full w-full object-cover">
                @else
                    <div class="flex flex-col items-center justify-center text-[#17365D] dark:text-slate-200 p-1 text-center" title="Foto profil toko belum tersedia">
                        <i data-lucide="building-2" class="h-6 w-6"></i>
                    </div>
                @endif
            </div>
            <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-200">
                <i data-lucide="package" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                {{ $store->products_count ?? $store->products()->count() }} Produk
            </span>
        </div>

        <h3 class="text-base font-bold text-slate-900 dark:text-white line-clamp-1">
            {{ $store->name }}
        </h3>

        <p class="mt-1.5 flex items-start gap-1.5 text-xs text-slate-500 dark:text-slate-400">
            <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B] shrink-0 mt-0.5"></i>
            <span class="line-clamp-2">{{ $store->address }}</span>
        </p>

        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 line-clamp-2">
            {{ $store->description ?: 'Deskripsi toko belum tersedia.' }}
        </p>

        <div class="mt-auto pt-5">
            <a href="{{ route('stores.show', $store->slug) }}"
               class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#17365D] bg-white px-4 py-2.5 text-sm font-semibold text-[#17365D] hover:bg-[#17365D] hover:text-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-[#17365D] transition">
                Lihat Toko
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</article>
