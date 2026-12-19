<?php


use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('/register', 'Auth/Register')->name('register');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');
