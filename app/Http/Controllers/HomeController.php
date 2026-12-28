<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount([
            'products' => function (Builder $query): void {
                $query->whereHas('store', fn (Builder $storeQuery) => $storeQuery->where('status', Store::STATUS_APPROVED));
            },
        ])->orderBy('id')->get();

        $latestStores = Store::approved()
            ->withCount('products')
            ->latest('approved_at')
            ->latest('id')
            ->take(6)
            ->get();

        $featuredProducts = Product::fromApprovedStore()
            ->with(['store', 'category'])
            ->orderByDesc('is_featured')
            ->latest('id')
            ->take(8)
            ->get();

        $stats = [
            'stores' => Store::approved()->count(),
            'products' => Product::fromApprovedStore()->count(),
            'categories' => $categories->count(),
        ];

        return view('public.home', compact('categories', 'latestStores', 'featuredProducts', 'stats'));
    }

    public function about(): View
    {
        return view('public.about');
    }
}
