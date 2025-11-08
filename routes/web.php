<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\OrderController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [ShopProductController::class, 'index'])->name('home');
Auth::routes();

// ================== ADMIN AREA ==================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Productos
    Route::resource('products', AdminProductController::class);
    // Usuarios
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);
});

// ================== CLIENT SHOP ==================
Route::middleware(['auth'])->prefix('shop')->name('shop.')->group(function () {
    // 📦 Catálogo y detalle de producto
    Route::get('/', [ShopProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ShopProductController::class, 'show'])->name('products.show');

    // 🛒 Carrito
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // 🧾 Órdenes
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});