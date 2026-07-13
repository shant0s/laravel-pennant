<?php

use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Support\Facades\Route;


Route::get('/users', [UserController::class, 'show']);

//This route is protected by the product-analytics feature flag using Pennant middleware. Since this is a new endpoint, middleware allows access control at the route level and avoids adding feature-related if/else logic in the controller.
Route::get('/products/analytics', [ProductController::class, 'analytics'])->middleware('feature:product-analytics');
Route::get('/products/{product}', [ProductController::class, 'show']);


