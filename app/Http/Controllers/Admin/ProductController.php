<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $selectedStore = trim((string) $request->query('toko', ''));

        $products = Product::with(['store', 'category'])
            ->search($search)
            ->when($selectedCategory !== '', fn ($q) => $q->where('category_id', $selectedCategory))
            ->when($selectedStore !== '', fn ($q) => $q->where('store_id', $selectedStore))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $stores = Store::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'stores',
            'search',
            'selectedCategory',
            'selectedStore'
        ));
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image_path && ! str_starts_with($product->image_path, 'images/')) {
            Storage::disk('public')->delete($product->image_path);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }
}
