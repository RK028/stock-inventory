<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');

Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
Route::get('orders/{order}/bill', [OrderController::class, 'bill'])->name('orders.bill');
