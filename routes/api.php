<?php

// (Actualizacion de autenticacion JWT)
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// El grupo "web" aporta sesión + CSRF (misma app Laravel+Vue, mismo dominio).
// "auth" responde 401 en JSON si no hay sesión iniciada.
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
});
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordRecoveryController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [PasswordRecoveryController::class, 'forgot']);
Route::post('/reset-password', [PasswordRecoveryController::class, 'reset']);
// (Actualizacion de autenticacion JWT)
