<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use LogicException;

class AuthController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $usuario = $request->attributes->get('authenticated_user');

        if (! $usuario instanceof Usuario) {
            throw new LogicException('El middleware de autenticación no adjuntó un usuario.');
        }

        $rol = DB::table('roles')
            ->where('id_roles', $usuario->id_roles)
            ->value('nombre');

        return response()->json([
            'id' => $usuario->id_usuarios,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'rol' => $rol,
        ]);
    }
}
