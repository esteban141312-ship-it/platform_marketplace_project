<?php

namespace App\Policies;

use App\Models\Usuario;

class ProductoPolicy
{
    /** Solo el propietario (vendedor activo) puede crear productos. */
    public function create(Usuario $usuario): bool
    {
        return $usuario->esVendedor();
    }
}