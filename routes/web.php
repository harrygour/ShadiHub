<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

    Route::middleware('auth')->group(function () {

    Route::view('/super-admin/dashboard', 'dashboard.super')
        ->name('super.dashboard');

    Route::view('/admin/dashboard', 'dashboard.admin')
        ->name('admin.dashboard');

    Route::view('/vendor/dashboard', 'dashboard.vendor')
        ->name('vendor.dashboard');

    Route::view('/customer/dashboard', 'dashboard.customer')
        ->name('customer.dashboard');

});