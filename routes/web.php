<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ProductController;

// ─── Public / Shop Routes ────────────────────────────────────────────
Route::get('/', [ShopController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/cart',                    [ShopController::class, 'cart'])->name('cart');
    Route::post('/cart/add',               [ShopController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update',            [ShopController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove',            [ShopController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout',                [ShopController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/place-order',   [ShopController::class, 'placeOrder'])->name('checkout.place');
    Route::post('/checkout/verify-payment',[ShopController::class, 'verifyPayment'])->name('checkout.verify');
    Route::get('/order/{order}/success',   [ShopController::class, 'orderSuccess'])->name('order.success');
});

// ─── Admin Routes ───────────────────────────────────────────────────
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'admin'])
     ->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('sliders', SliderController::class);
    Route::resource('products', ProductController::class);
});
