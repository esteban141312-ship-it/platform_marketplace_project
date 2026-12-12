<?php

use App\Http\Controllers\PasswordRecoveryController;
use Illuminate\Support\Facades\Route;

Route::post('/forgot-password', [PasswordRecoveryController::class, 'forgot']);
Route::post('/reset-password', [PasswordRecoveryController::class, 'reset']);
