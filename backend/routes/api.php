<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SubscribeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:sign-in')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/user/update', [AuthController::class, 'updateUser'])->middleware('auth:sanctum');
    Route::post('/demo/login', [DemoController::class, 'login'])->middleware('throttle:demo-guests')->name('demo.login');
});

Route::get('/catalogue', [ProductController::class, 'catalogue']);
Route::get('/delivery', [OrderController::class, 'delivery']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/categories', [ProductController::class, 'categories']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/brands/{category}', [ProductController::class, 'brands']);
Route::get('/products/category/{category}', [ProductController::class, 'productsByCategory']);
Route::get('/products/brand/{brand}', [ProductController::class, 'productsByBrand']);
Route::get('/products/{id}', [ProductController::class, 'show'])->whereNumber('id');
Route::get('/products/{product}/related', [ProductController::class, 'related'])->whereNumber('product');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/buy', [CartController::class, 'buy'])->name('cart.buy');
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
    Route::get('/purchases', [PurchaseController::class, 'userPurchases']);

    Route::post('/checkout', [CheckoutController::class, 'processCheckout']);
    Route::post('/subscribe', [SubscribeController::class, 'store']);
    Route::post('/contact', [ContactController::class, 'store']);
});
