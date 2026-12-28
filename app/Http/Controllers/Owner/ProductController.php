<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $store = $request->user()->store;
        abort_if(! $store, 404, 'Anda belum memiliki toko.');

        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $products = $store->products()
            ->with('category')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->where('category_id', $selectedCategory);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('owner.products.index', compact('store', 'products', 'categories', 'search', 'selectedCategory'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Product::class);

        $store = $request->user()->store;
        $categories = Category::orderBy('name')->get();

        return view('owner.products.create', compact('store', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $store = $request->user()->store;

        $validated = $this->validateProduct($request);

        $baseSlug = Str::slug($validated['name']) ?: 'produk';
        $slug = "{$baseSlug}-{$store->id}";
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$store->id}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        $isReferenceImage = false;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $store->products()->create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? null,
            'is_simulation_price' => $request->boolean('is_simulation_price'),
            'unit' => $validated['unit'],
            'stock_status' => $validated['stock_status'] ?: null,
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'image_path' => $imagePath,
            'is_reference_image' => $isReferenceImage,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan ke katalog toko Anda.');
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        $categories = Category::orderBy('name')->get();

        return view('owner.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $validated = $this->validateProduct($request);

        if ($product->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']) ?: 'produk';
            $slug = "{$baseSlug}-{$product->store_id}";
            $counter = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = "{$baseSlug}-{$product->store_id}-{$counter}";
                $counter++;
            }
            $product->slug = $slug;
        }

        if ($request->hasFile('image')) {
            if ($product->image_path && ! str_starts_with($product->image_path, 'images/')) {
                Storage::disk('public')->delete($product->image_path);
            }
            $product->image_path = $request->file('image')->store('products', 'public');
            $product->is_reference_image = false;
        }

        $product->fill([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? null,
            'is_simulation_price' => $request->boolean('is_simulation_price'),
            'unit' => $validated['unit'],
            'stock_status' => $validated['stock_status'] ?: null,
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $product->save();

        return redirect()->route('owner.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        if ($product->image_path && ! str_starts_with($product->image_path, 'images/')) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'price' => ['nullable', 'integer', 'min:100'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_status' => ['nullable', Rule::in([
                Product::STOCK_AVAILABLE,
                Product::STOCK_LIMITED,
                Product::STOCK_OUT_OF_STOCK,
            ])],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'price.min' => 'Harga produk minimal Rp 100.',
            'image.image' => 'Foto produk harus berupa gambar (JPG, PNG, atau WEBP).',
            'image.max' => 'Ukuran foto produk maksimal 2 MB.',
        ]);
    }
}
