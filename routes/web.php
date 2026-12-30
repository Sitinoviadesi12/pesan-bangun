<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use App\Http\Controllers\Owner\StoreProfileController;
use App\Http\Controllers\Owner\SubscriptionController as OwnerSubscriptionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/toko', [StoreController::class, 'index'])->name('stores.index');
Route::get('/toko/{store:slug}', [StoreController::class, 'show'])->name('stores.show');
Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Autentikasi
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/daftar-mitra', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar-mitra', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Pemilik Toko (Mitra)
Route::middleware(['auth', 'role:store_owner'])
    ->prefix('mitra')
    ->name('owner.')
    ->group(function (): void {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/toko', [StoreProfileController::class, 'edit'])->name('store.edit');
        Route::put('/toko', [StoreProfileController::class, 'update'])->name('store.update');
        Route::resource('produk', OwnerProductController::class)
            ->parameters(['produk' => 'product'])
            ->except(['show'])
            ->names('products');
        Route::get('/langganan', [OwnerSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('/langganan', [OwnerSubscriptionController::class, 'store'])->name('subscriptions.store');
    });

// Dashboard Admin Platform
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/toko', [AdminStoreController::class, 'index'])->name('stores.index');
        Route::get('/toko/{store}/edit', [AdminStoreController::class, 'edit'])->name('stores.edit');
        Route::put('/toko/{store}', [AdminStoreController::class, 'update'])->name('stores.update');
        Route::patch('/toko/{store}/setujui', [AdminStoreController::class, 'approve'])->name('stores.approve');
        Route::patch('/toko/{store}/tolak', [AdminStoreController::class, 'reject'])->name('stores.reject');
        Route::patch('/toko/{store}/toggle-status', [AdminStoreController::class, 'toggleStatus'])->name('stores.toggle');
        Route::delete('/toko/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');

        Route::resource('kategori', AdminCategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except(['show'])
            ->names('categories');

        Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/pengguna/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/langganan', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('/langganan', [AdminSubscriptionController::class, 'store'])->name('subscriptions.store');
        Route::patch('/langganan/{subscription}/setujui', [AdminSubscriptionController::class, 'approve'])->name('subscriptions.approve');
        Route::patch('/langganan/{subscription}/tolak', [AdminSubscriptionController::class, 'reject'])->name('subscriptions.reject');
    });
