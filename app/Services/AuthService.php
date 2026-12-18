<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * @return array{id: int, nombre: string, correo: string, rol: string|null}
     */
    public function profileFor(Usuario $usuario): array
    {
        return [
            'id' => $usuario->id_usuarios,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'rol' => $this->roleFor($usuario),
        ];
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function hasAnyRole(Usuario $usuario, array $roles): bool
    {
        $role = $this->roleFor($usuario);

        return $role !== null && in_array($role, $roles, true);
    }

    private function roleFor(Usuario $usuario): ?string
    {
        return DB::table('roles')
            ->where('id_roles', $usuario->id_roles)
            ->where('estado', true)
            ->value('nombre');
    }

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
