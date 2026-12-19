<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'orden'     => ['sometimes', 'in:nombre,precio'],
            'direccion' => ['sometimes', 'in:asc,desc'],
        ]);

        $orden = $validated['orden'] ?? 'nombre';
        $direccion = $validated['direccion'] ?? 'asc';

        $productos = Producto::where('estado', true)
            ->orderBy($orden, $direccion)
            ->paginate(10);

        return response()->json($productos);
    }
}