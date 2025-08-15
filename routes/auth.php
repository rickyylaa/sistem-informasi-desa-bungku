<?php

use Illuminate\Support\Facades\Route;

Route::middleware('redirect')->group(function () {
    Route::get('{role}/login/', [App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login.role');
    Route::post('{role}/login/', [App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register.store');

    Route::get('/verify', [App\Http\Controllers\Auth\VerifyController::class, 'index'])->name('verify');
    Route::post('/verify', [App\Http\Controllers\Auth\VerifyController::class, 'store'])->name('verify.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
});
