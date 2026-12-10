<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RegistroController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'string', 'email', 'max:150', 'unique:usuarios,correo'],
            'contrasena' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $roleId = DB::table('roles')
            ->where('nombre', 'cliente')
            ->where('estado', true)
            ->value('id_roles');

        if ($roleId === null) {
            throw new RuntimeException('No existe un rol cliente activo. Ejecuta los seeders de la base de datos.');
        }

        Usuario::create([
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
            'contrasena' => $validated['contrasena'],
            'id_roles' => $roleId,
        ]);

        return back()->with('success', 'Tu cuenta se creó correctamente.');
    }
}
