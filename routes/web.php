<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('/register', 'Auth/Register')->name('register');
Route::inertia('/login', 'Auth/Login')->name('login');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');
Route::get('/productos', [ProductController::class, 'index'])->name('productos.index');