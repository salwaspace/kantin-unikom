<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuCategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StallCategoryController;
use App\Http\Controllers\StallController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::middleware('auth')->group(function () {
    Route::get('/kategori-menu', [MenuCategoryController::class, 'index'])
        ->name('menu-categories.index');

    Route::post('/kategori-menu', [MenuCategoryController::class, 'store'])
        ->name('menu-categories.store');

    Route::patch('/kategori-menu/{category}', [MenuCategoryController::class, 'update'])
        ->name('menu-categories.update');

    Route::delete('/kategori-menu/{category}', [MenuCategoryController::class, 'destroy'])
        ->name('menu-categories.destroy');

    Route::resource('kategori-stan', StallCategoryController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['kategori-stan' => 'category'])
        ->names('stall-categories');

    Route::resource('stan', StallController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['stan' => 'stall'])
        ->names('stalls');

    Route::resource('menu', MenuController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['menu' => 'menu'])
        ->names('menus');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});