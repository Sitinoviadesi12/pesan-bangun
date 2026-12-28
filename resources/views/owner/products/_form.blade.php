<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Produk</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required
                   placeholder="Contoh: Semen Tiga Roda 50 Kg"
                   class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Produk</label>
            <select id="category_id" name="category_id" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div>
            <label for="price" class="block text-sm font-medium text-slate-700 mb-1.5">Harga (Rp) — opsional</label>
            <input id="price" name="price" type="number" min="100" value="{{ old('price', $product->price ?? '') }}"
                   placeholder="Kosongkan jika belum tersedia"
                   class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
        </div>

        <div>
            <label for="unit" class="block text-sm font-medium text-slate-700 mb-1.5">Satuan Barang</label>
            <input id="unit" name="unit" type="text" value="{{ old('unit', $product->unit ?? '') }}" required
                   placeholder="sak, kg, m3, batang, dus, pcs"
                   class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
        </div>

        <div>
            <label for="stock_status" class="block text-sm font-medium text-slate-700 mb-1.5">Ketersediaan Produk</label>
            <select id="stock_status" name="stock_status"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
                <option value="" @selected(old('stock_status', $product->stock_status ?? '') === '')>
                    Belum tersedia
                </option>
                <option value="{{ \App\Models\Product::STOCK_AVAILABLE }}" @selected(old('stock_status', $product->stock_status ?? '') === \App\Models\Product::STOCK_AVAILABLE)>
                    Tersedia
                </option>
                <option value="{{ \App\Models\Product::STOCK_LIMITED }}" @selected(old('stock_status', $product->stock_status ?? '') === \App\Models\Product::STOCK_LIMITED)>
                    Stok Terbatas
                </option>
                <option value="{{ \App\Models\Product::STOCK_OUT_OF_STOCK }}" @selected(old('stock_status', $product->stock_status ?? '') === \App\Models\Product::STOCK_OUT_OF_STOCK)>
                    Stok Habis
                </option>
            </select>
        </div>

        <div>
            <label for="stock_quantity" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah Stok — opsional</label>
            <input id="stock_quantity" name="stock_quantity" type="number" min="0" max="100000"
                   value="{{ old('stock_quantity', $product->stock_quantity ?? '') }}"
                   placeholder="Misal: 50"
                   class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Produk</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Tuliskan merek, ukuran, spesifikasi, atau catatan pengiriman..."
                  class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#17365D] focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1.5">Foto Asli Produk (JPG/PNG/WEBP, maks 2MB)</label>
        @if (! empty($product))
            <div class="mb-3 flex items-center gap-3">
                <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" class="h-24 w-28 rounded-xl border border-slate-200 object-cover">
                <span class="text-xs text-slate-500">
                    {{ $product->usesReferenceImage() ? 'Saat ini menggunakan foto referensi kategori. Unggah foto asli produk toko untuk menggantinya.' : 'Foto asli produk yang telah diunggah.' }}
                </span>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/*"
               class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#17365D]/10 file:px-3 file:py-2 file:font-semibold file:text-[#17365D]">
    </div>

    <div class="space-y-2.5">
        <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_simulation_price" value="1" @checked(old('is_simulation_price', $product->is_simulation_price ?? false))
                   class="rounded border-slate-300 text-amber-600">
            <span>Tandai sebagai <strong>harga simulasi — perlu konfirmasi toko</strong> (hapus centang hanya jika sudah harga resmi toko)</span>
        </label>

        <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))
                   class="rounded border-slate-300 text-[#17365D]">
            <span>Tampilkan sebagai produk unggulan di beranda</span>
        </label>
    </div>
</div>
