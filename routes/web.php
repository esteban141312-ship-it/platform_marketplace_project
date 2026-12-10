<?php

use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');
