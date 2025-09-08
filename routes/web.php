<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;

// ---------------- Public Pages ----------------
Route::get('/', [ProductController::class, 'homepage'])->name('home');
Route::get('/collection', [ProductController::class, 'collection'])->name('collection');
Route::get('/index', [ProductController::class, 'showcase'])->name('index');
Route::get('/brand', [ProductController::class, 'brand'])->name('brand');
Route::get('/show/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Category wise products
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ---------------- Auth (guest-only) ----------------
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('signup');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
 

Route::get('/password/forgot', [AuthController::class, 'showForgot'])
    ->name('password.request');

Route::post('/password/email', [AuthController::class, 'emailResetLink'])
    ->name('password.email');

Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/password/reset', [AuthController::class, 'reset'])
    ->name('password.update');

 

});

// ---------------- User Routes ----------------
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
   
Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::post('/change-password', [AuthController::class, 'updatePassword'])
        ->name('password.update.user');
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/wishlist/count', [WishlistController::class, 'count'])->name('wishlist.count');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Orders (user's own orders)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/update/{order}', [OrderController::class, 'update'])->name('orders.update');
});

// ---------------- Admin Routes ----------------
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Product CRUD
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');
        Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::delete('/products/{id}/force', [ProductController::class, 'forceDestroy'])->name('products.forceDestroy');

        // Orders
        Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'adminShow'])->name('orders.show');
        Route::put('/orders/{order}', [OrderController::class, 'adminUpdate'])->name('orders.update');
        Route::delete('/orders/{order}', [OrderController::class, 'adminDestroy'])->name('orders.destroy');
    });
