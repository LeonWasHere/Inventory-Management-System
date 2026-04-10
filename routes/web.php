<?php
/**
 * Author: Leon Wasiliew
 * Date: 2025-12-13
 * INET2005
 */

/**
 * Resource: https://laravel.com/docs/12.x/routing
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// Default welcome page
Route::get('/', function () {
    return view('welcome');
});

// ----------------------- Category Routes -----------------------

// Displays all categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Shows form to create new category
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');

// Saves new category
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

// Shows form to edit an existing category
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

// Updates an existing category
Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');

// ----------------------- Product Routes -----------------------

// Prevents conflicting root route ('/')

Route::prefix('items')->group(function () {

    // Displays all products
    Route::get('/', [ProductController::class, 'index'])->name('products.index');

    // Shows form to create new product
    Route::get('/create', [ProductController::class, 'create'])->name('products.create');

    // Saves new category
    Route::post('/', [ProductController::class, 'store'])->name('products.store');

    // Shows form to edit an existing product
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

    // Updates an existing product
    Route::put('/{product}', [ProductController::class, 'update'])->name('products.update');

    // Deletes an existing product
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});