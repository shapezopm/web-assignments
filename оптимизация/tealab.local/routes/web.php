<?php

use App\Http\Controllers\WayController;
use Illuminate\Support\Facades\Route;



Route::redirect('/', '/index');

Route::get('/index', [WayController::class, 'index'])->name('index');

Route::get('/create', [WayController::class, 'create'])->name('create');
Route::post('/create', [WayController::class, 'store'])->name('store');

Route::get('/recipes/{id}', [WayController::class, 'show'])->name('recipes.show');

Route::get('/recipes/{id}/edit', [WayController::class, 'edit'])->name('recipes.edit');

Route::put('/recipes/{id}', [WayController::class, 'update'])->name('recipes.update');

Route::delete('/recipes/{id}', [WayController::class, 'destroy'])->name('recipes.destroy');