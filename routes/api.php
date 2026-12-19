<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Middleware\AuthenticateApiToken;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::post('/forgot-password', [PasswordRecoveryController::class, 'forgot']);
Route::post('/reset-password', [PasswordRecoveryController::class, 'reset']);
Route::get('/profile', [AuthController::class, 'profile'])->middleware(AuthenticateApiToken::class);
Route::get('/products', [ProductController::class, 'index']);