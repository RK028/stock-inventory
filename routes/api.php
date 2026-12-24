<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
// The customer is looked up by email, e.g. /api/customers/ravi@example.com/history
Route::get('/customers/{customer:email}/history',[OrderController::class, 'customerHistory'])->name('api.customers.history');

Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('api.products.low-stock');
