<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SUBO HOTEL - Product Catalog Routes
|--------------------------------------------------------------------------
| Add this block into your existing routes/web.php (merge, don't replace).
|
| Route::resource(...) generates the full CRUD set below for each
| controller in one line, using route model binding on {category}/
| {product} (bound by slug — see Category/Product::getRouteKeyName()):
|
|   GET    /categories                index    categories.index
|   GET    /categories/create         create   categories.create
|   POST   /categories                store    categories.store
|   GET    /categories/{category}     show     categories.show
|   GET    /categories/{category}/edit edit     categories.edit
|   PUT    /categories/{category}     update   categories.update
|   DELETE /categories/{category}     destroy  categories.destroy
|
| (and the same shape for /products / {product}).
|
| Browsing the catalog requires a signed-in account (guest or admin).
| Creating/editing/deleting requires the 'admin' role.
*/

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'show']);

    Route::resource('products', ProductController::class)
        ->only(['index', 'show']);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['index', 'show']);

    Route::resource('products', ProductController::class)
        ->except(['index', 'show']);
});
