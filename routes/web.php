<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockInController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Master Data
Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);

// Transaksi
Route::resource('stock-ins', StockInController::class)->only(['index', 'store']);
Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);