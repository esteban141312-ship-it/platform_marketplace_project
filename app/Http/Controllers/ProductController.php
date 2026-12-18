<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index (Request $request)
    {
        $validated = $request->vaLidate ([
        'orden' => ['sometimes', 'in: nombre,precio'],
        'direccion' => ['sometimes','in: asc,desc']
        ]);
        
        $orden = $validated['orden'] ?? 'nombre';
        $direccion = $validated['direccion'] ?? 'asc';
        
        
        }
}
