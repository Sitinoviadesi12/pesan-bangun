<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store;

        $stats = [
            'total_products' => $store ? $store->products()->count() : 0,
            'available_products' => $store ? $store->products()->where('stock_status', Product::STOCK_AVAILABLE)->count() : 0,
            'limited_products' => $store ? $store->products()->where('stock_status', Product::STOCK_LIMITED)->count() : 0,
            'out_of_stock_products' => $store ? $store->products()->where('stock_status', Product::STOCK_OUT_OF_STOCK)->count() : 0,
            'unconfirmed_products' => $store ? $store->products()->whereNull('stock_status')->count() : 0,
            'missing_price_products' => $store ? $store->products()->whereNull('price')->count() : 0,
            'simulation_price_products' => $store ? $store->products()->where('is_simulation_price', true)->count() : 0,
        ];

        $recentProducts = $store
            ? $store->products()->with('category')->latest('id')->take(5)->get()
            : collect();

        return view('owner.dashboard', compact('store', 'stats', 'recentProducts'));
    }
}
