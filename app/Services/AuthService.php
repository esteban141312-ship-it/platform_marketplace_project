<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function findByEmail(string $correo): ?Usuario
    {
        return Usuario::query()
            ->where('correo', $correo)
            ->where('estado', true)
            ->first();
    }

    public function findForLogin(string $correo): ?Usuario
    {
        return Usuario::query()
            ->where('correo', $correo)
            ->first();
    }

    public function verifyPassword(Usuario $usuario, string $contrasena): bool
    {
        return Hash::check($contrasena, $usuario->contrasena);
    }

    public function recordLastAccess(Usuario $usuario): void
    {
        $usuario->forceFill(['fecha_ultimo_acceso' => now()])->save();
    }

    public function updatePassword(Usuario $usuario, string $contrasena): void
    {
        $usuario->contrasena = $contrasena;
        $usuario->save();
    }
}
