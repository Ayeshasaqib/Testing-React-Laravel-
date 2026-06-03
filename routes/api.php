<?php

use App\Http\Controllers\ProductController;
//use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'getProducts']);
Route::get('/product/{id}', [ProductController::class, 'getProduct']);
Route::post('/product', [ProductController::class, 'addProduct']);
Route::get('/category/{category}', [ProductController::class, 'getByCategory']);
Route::get('/filter/topRated', [ProductController::class, 'getTopRated']);
Route::get('/filter/bestSellers', [ProductController::class, 'getBestSellers']);
Route::get('/products/search', [ProductController::class, 'searchProducts']);
Route::get('/products/filterBy', [ProductController::class, 'filterProducts']);
Route::get('/products/{list}', [ProductController::class, 'listOfProducts']);

//these routes aren't using REST API RULE LIKE INDEX< SHOW < DELETE , EDIT< UPDATE <STORE methods,
//they will look more aligned if we use that
//we should prefer to use named routes
Route::controller(ProductController::class)->group(function (){
    Route::get('/products','getProducts');
    Route::get('/product/{id}','getProduct');
    Route::post('/product','addProduct');
    Route::get('/category/{category}','getByCategory');
    Route::get('/filter/topRated','getTopRated');
    Route::get('/filter/bestSellers','getBestSellers');
    Route::get('/products/search','searchProducts');
    Route::get('/products/filterBy','filterProducts');
    Route::get('/products/{list}','listOfProducts');
});
