<?php

use App\Http\Controllers\FeatOneController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewUrlController;
use App\Http\Controllers\OldUrlController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('auth');
Route::get('/old-url', [OldUrlController::class, 'index']);
Route::get('/new-url', [NewUrlController::class, 'index']);

Route::resource('feat-ones', FeatOneController::class)->middleware('auth');
// Route::get('/old-url', function (){
//
//    if(Feature::active('new-url')){
//        return redirect('/new-url');
//    }
//
//    return 'You are on the old url.';
// });
//
// Route::get('/new-url', function (){
//    if (Feature::active('new-url')) {
//        return 'You are on the new url.';
//    }
//
//    return redirect('/old-url');
// });

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
