<?php

namespace App\Services;

use App\Models\Usuario;

class AuthService
{
    public function findByEmail(string $correo): ?Usuario
    {
        return Usuario::query()
            ->where('correo', $correo)
            ->where('estado', true)
            ->first();
    }

    public function updatePassword(Usuario $usuario, string $contrasena): void
    {
        $usuario->contrasena = $contrasena;
        $usuario->save();
    }
}
