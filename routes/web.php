<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PublicNewsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ROUTE PUBLIK
Route::get('/', [PublicNewsController::class, 'index'])->name('home');
Route::get('/news/{slug}', [PublicNewsController::class, 'show'])->name('news.show');
Route::get('/category/{slug}', [PublicNewsController::class, 'byCategory'])->name('category.news');

// ROUTE AUTENTIKASI
Auth::routes();

// ROUTE YANG DILINDUNGI LOGIN
Route::middleware(['auth'])->group(function () {
    // Redirect after login (default)
    Route::get('/home', function() {
        return redirect()->route('admin.dashboard');
    })->name('home');
    
    // Admin routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('news', NewsController::class);
    });
});