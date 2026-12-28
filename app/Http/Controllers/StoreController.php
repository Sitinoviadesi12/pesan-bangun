<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $stores = Store::approved()
            ->withCount('products')
            ->search($search)
            ->latest('approved_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.stores.index', compact('stores', 'search'));
    }

    public function show(Request $request, Store $store): View
    {
        abort_if($store->status !== Store::STATUS_APPROVED, 404);

        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $categories = Category::whereHas('products', function ($query) use ($store): void {
            $query->where('store_id', $store->id);
        })->orderBy('name')->get();

        $products = $store->products()
            ->with(['category', 'store'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $selectedCategory));
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.stores.show', compact(
            'store',
            'categories',
            'products',
            'search',
            'selectedCategory'
        ));
    }
}
