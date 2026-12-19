<?php

use App\Http\Controllers\{DashboardController, UserController, SellerController, CategoryController, ProductController, OrderController};
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('users', UserController::class)->except(['show']);
Route::resource('sellers', SellerController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('products', ProductController::class)->except(['show']);
Route::resource('orders', OrderController::class)->except(['show']);
