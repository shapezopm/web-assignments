<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Models\Book;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/books');

Route::get('/books', [BookController::class, 'index']) -> name('books.index') ;
Route::get('/books/create', [BookController::class, 'create']) -> name('books.create');
Route::post('/books', [BookController::class, 'store']) -> name('books.store');
// Route::get('/books', [BookController::class, 'n1']);
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');