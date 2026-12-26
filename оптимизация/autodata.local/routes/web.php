<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/', [CarController::class, 'index'])->name('home');

Route::get('/analytics/customers', [CarController::class, 'customers'])->name('analytics.customers');
Route::get('/analytics/orders', [CarController::class, 'orders'])->name('analytics.orders');
Route::get('/analytics/top-customers', [CarController::class, 'topCustomers'])->name('analytics.top');
Route::get('/analytics/average-check', [CarController::class, 'averageCheck'])->name('analytics.average');
Route::get('/analytics/most-expensive-car', [CarController::class, 'mostExpensiveCar'])->name('analytics.expensive');