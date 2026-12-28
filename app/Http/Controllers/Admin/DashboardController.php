<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_stores' => Store::count(),
            'approved_stores' => Store::where('status', Store::STATUS_APPROVED)->count(),
            'pending_stores' => Store::where('status', Store::STATUS_PENDING)->count(),
            'inactive_stores' => Store::where('status', Store::STATUS_INACTIVE)->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'store_owners' => User::where('role', User::ROLE_STORE_OWNER)->count(),
        ];

        $pendingStores = Store::with('user')
            ->where('status', Store::STATUS_PENDING)
            ->latest('id')
            ->take(5)
            ->get();

        $latestProducts = Product::with(['store', 'category'])
            ->latest('id')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingStores', 'latestProducts'));
    }
}
