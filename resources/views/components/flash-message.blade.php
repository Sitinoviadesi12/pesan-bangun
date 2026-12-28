@if (session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 dark:border-emerald-800 dark:bg-emerald-950/70 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 shadow-xs">
        <i data-lucide="check-circle-2" class="h-5 w-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 dark:border-rose-800 dark:bg-rose-950/70 px-4 py-3 text-sm text-rose-800 dark:text-rose-200 shadow-xs">
        <i data-lucide="alert-circle" class="h-5 w-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 dark:border-rose-800 dark:bg-rose-950/70 px-4 py-3 text-sm text-rose-800 dark:text-rose-200 shadow-xs">
        <div class="flex items-center gap-2 font-semibold mb-1">
            <i data-lucide="alert-triangle" class="h-4 w-4 text-rose-600 dark:text-rose-400"></i>
            <span>Periksa kembali input Anda:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-rose-700 dark:text-rose-300">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
