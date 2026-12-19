<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'correo', 'contrasena', 'id_roles'])]
class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuarios';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed',
            'estado' => 'boolean',
            'fecha_ultimo_acceso' => 'datetime',
        ];
    }
}
