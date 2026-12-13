<?php

use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

// Página Vue con el formulario (solo vendedores con sesión iniciada)
Route::get('/productos/crear', fn () => Inertia::render('Productos/Crear', [
    'categorias' => Categoria::where('estado', true)->get(['id_categorias', 'nombre']),
]))->middleware('auth')->can('create', Producto::class)->name('productos.crear');
