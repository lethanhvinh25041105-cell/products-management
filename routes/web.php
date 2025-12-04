<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect homepage to products
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Public Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/products', function() {
    $products = \App\Models\Product::with('category')->active()->latest()->paginate(12);
    return view('products.index', compact('products'));
})->name('products.index');

// Admin Routes với prefix 'admin'
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
});
