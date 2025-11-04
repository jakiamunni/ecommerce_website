<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;

// -------------------- PUBLIC ROUTES --------------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// -------------------- AUTH ROUTES --------------------
Auth::routes(['verify' => false]);

// Default Laravel logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// -------------------- AFTER LOGIN --------------------
// Dashboard (accessible to all authenticated users)
Route::get('/dashboard', [HomeController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// Welcome page (accessible to authenticated users)
// Use role-based redirection if needed
Route::get('/welcome', function () {
    $user = Auth::user();

    // Check the role directly
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // For customer or other roles
    return view('welcome', compact('user'));
})->middleware('auth')->name('welcome');


// Shop route
Route::get('/shop', function () {
    return Auth::check() ? redirect()->route('welcome') : redirect()->route('login');
})->name('shop');

// Admin dashboard (admin only)
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware('role:admin')->name('admin.dashboard');

// -------------------- FALLBACK --------------------
Route::fallback(function () {
    return view('page404');
});
