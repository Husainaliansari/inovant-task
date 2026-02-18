<?php

use Illuminate\Support\Facades\Route;

// Product APIs
Route::apiResource('products', \App\Http\Controllers\Api\ProductController::class)->names('api.products');

// Cart APIs (user_id = 1 is hardcoded in the controller)
Route::apiResource('cart', \App\Http\Controllers\Api\CartController::class)->except(['show'])->names('api.cart');
Route::delete('cart/clear', [\App\Http\Controllers\Api\CartController::class, 'clear'])->name('api.cart.clear');

// Order APIs (user_id = 1 is hardcoded in the controller)
Route::apiResource('orders', \App\Http\Controllers\Api\OrderController::class)->only(['index', 'store', 'show'])->names('api.orders');
