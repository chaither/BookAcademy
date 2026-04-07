<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $features = \App\Models\Feature::where('is_active', true)->orderBy('sort_order')->get();
    return view('welcome', compact('features'));
});

// Authentication
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Simplified protection)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('admin/features', \App\Http\Controllers\FeatureController::class)->names('admin.features');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/marketing', function () {
    return view('marketing');
})->name('marketing');

Route::get('/addons', function () {
    return view('addons');
})->name('addons');

Route::get('/bookstore', function () {
    return view('bookstore');
})->name('bookstore');
