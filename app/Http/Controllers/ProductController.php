<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $selectedStore = trim((string) $request->query('toko', ''));
        $sort = trim((string) $request->query('urutkan', 'terbaru'));

        $productsQuery = Product::fromApprovedStore()
            ->with(['store', 'category'])
            ->search($search)
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $selectedCategory));
            })
            ->when($selectedStore !== '', function ($query) use ($selectedStore): void {
                $query->whereHas('store', fn ($q) => $q->where('slug', $selectedStore));
            });

        match ($sort) {
            'termurah' => $productsQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END ASC')->orderBy('price'),
            'termahal' => $productsQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END ASC')->orderByDesc('price'),
            default => $productsQuery->orderByDesc('is_featured')->latest('id'),
        };

        $products = $productsQuery->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $stores = Store::approved()->orderBy('name')->get();

        return view('public.products.index', compact(
            'products',
            'categories',
            'stores',
            'search',
            'selectedCategory',
            'selectedStore',
            'sort'
        ));
    }

    public function show(Product $product): View
    {
        abort_if($product->store?->status !== Store::STATUS_APPROVED, 404);

        $product->load(['store', 'category']);

        $relatedProducts = Product::fromApprovedStore()
            ->with(['store', 'category'])
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product): void {
                $query->where('category_id', $product->category_id)
                    ->orWhere('store_id', $product->store_id);
            })
            ->latest('id')
            ->take(4)
            ->get();

        return view('public.products.show', compact('product', 'relatedProducts'));
    }
}
