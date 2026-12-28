@props(['product'])

@php
    $stockBadge = match($product->stock_status) {
        \App\Models\Product::STOCK_AVAILABLE => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/80 dark:text-emerald-300 dark:border-emerald-800',
        \App\Models\Product::STOCK_LIMITED => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/80 dark:text-amber-300 dark:border-amber-800',
        \App\Models\Product::STOCK_OUT_OF_STOCK => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/80 dark:text-rose-300 dark:border-rose-800',
        default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800/90 dark:text-slate-200 dark:border-slate-700',
    };
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md dark:border-slate-800 dark:bg-slate-900 transition duration-200">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800">
        <img src="{{ $product->display_image_url }}"
             alt="{{ $product->name }}"
             onerror="this.onerror=null;this.src='{{ $product->fallback_image_url }}';"
             class="h-full w-full object-cover group-hover:scale-105 transition duration-300">

        <span class="absolute top-3 left-3 inline-flex items-center rounded-lg bg-white/95 dark:bg-slate-900/90 px-2.5 py-1 text-xs font-medium text-[#17365D] dark:text-slate-100 shadow-xs">
            {{ $product->category->name ?? 'Material' }}
        </span>

        <span class="absolute top-3 right-3 inline-flex items-center rounded-lg border px-2 py-0.5 text-[11px] font-medium {{ $stockBadge }}">
            {{ $product->formatted_stock }}
        </span>

        @if ($product->usesReferenceImage())
            <span class="absolute bottom-2.5 left-3 inline-flex items-center rounded-md bg-slate-900/75 px-2 py-0.5 text-[10px] font-medium text-white">
                Foto referensi kategori
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        <a href="{{ route('products.show', $product->slug) }}"
           class="text-sm sm:text-base font-semibold text-slate-900 dark:text-white line-clamp-2 min-h-[2.75rem] hover:text-[#17365D] dark:hover:text-[#F59E0B] transition">
            {{ $product->name }}
        </a>

        <div class="mt-2 flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
            @if ($product->price !== null)
                <span class="text-lg font-bold text-[#17365D] dark:text-[#F59E0B]">{{ $product->formatted_price }}</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">/ {{ $product->unit }}</span>
            @else
                <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">{{ $product->formatted_price }}</span>
                <span class="text-xs text-slate-400">• Satuan: {{ $product->unit }}</span>
            @endif
        </div>

        @if ($product->price !== null && $product->is_simulation_price)
            <p class="mt-1 text-[11px] font-medium text-amber-700 dark:text-amber-400">
                Harga simulasi — perlu konfirmasi toko
            </p>
        @endif

        <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-300">
            <a href="{{ route('stores.show', $product->store->slug) }}" class="inline-flex items-center gap-1.5 truncate hover:text-[#17365D] dark:hover:text-white font-medium">
                <i data-lucide="store" class="h-3.5 w-3.5 text-[#F59E0B] shrink-0"></i>
                <span class="truncate">{{ $product->store->name }}</span>
            </a>
        </div>

        <div class="mt-auto pt-4">
            <a href="{{ route('products.show', $product->slug) }}"
               class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#17365D] px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-[#1f4575] dark:bg-[#1f4575] dark:hover:bg-[#2a5790] transition">
                Lihat Detail & Pesan
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</article>
