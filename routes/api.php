<?php

use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AdminFeatureController;


Route::get('/users', [UserController::class, 'show']);

//This route is protected by the product-analytics feature flag using Pennant middleware. Since this is a new endpoint, middleware allows access control at the route level and avoids adding feature-related if/else logic in the controller.
Route::get('/products/analytics', [ProductController::class, 'analytics'])->middleware('feature-scope:product-analytics,disabled');
Route::get('/products/analytics2', [ProductController::class, 'analyticsV2'])->middleware('feature-scope:product-analytics,enabled');
// Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('feature-scope:product-supplier-info');
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::get('/admin/features/organization/enable/{organization}/{feature}',[AdminFeatureController::class, 'enable']);
Route::get('/admin/features/organization/disable/{organization}/{feature}',[AdminFeatureController::class, 'disable']);

Route::get('/admin/features/user/enable/{user}/{feature}',[AdminFeatureController::class, 'enableForUser']);
Route::get('/admin/features/user/disable/{user}/{feature}',[AdminFeatureController::class, 'disableForUser']);

