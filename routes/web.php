<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'welcome'])->name('welcome');

// Posts

Route::get('/posts/index', [PostController::class, 'index'])->name('index');
Route::get('/posts/create', [PostController::class, 'create'])->name('create');
Route::post('/posts', [PostController::class, 'stored'])->name('stored');
Route::get('/posts/confirmation', [PostController::class, 'confirmation'])->name('confirmation');
Route::get('/posts/show/{post}', [PostController::class, 'show'])->name('show_post');
Route::get('/posts/edit/{post}', [PostController::class, 'edit'])->name('edit_post');
Route::put('/posts/update/{post}', [PostController::class, 'update'])->name('update_post');
Route::delete('/posts/delete/{post}', [PostController::class, 'destroy'])->name('delete_post');

// Products

Route::get('/products/index', [ProductController::class, 'index'])->name('products_index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products_create');
Route::post('/products', [ProductController::class, 'store'])->name('store');
Route::get('/products/show/{product}', [ProductController::class, 'show'])->name('show_product');
Route::get('/products/edit/{product}', [ProductController::class, 'edit'])->name('edit_product');
Route::put('/products/update/{product}', [ProductController::class, 'update'])->name('update_product');
Route::delete('/products/delete/{product}', [ProductController::class, 'destroy'])->name('delete_product');
