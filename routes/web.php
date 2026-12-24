<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');

Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
Route::get('orders/{order}/bill', [OrderController::class, 'bill'])->name('orders.bill');

Route::resource('products', ProductController::class)->only(['index', 'create', 'store']);
