<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'nombre', 'descripcion', 'precio', 'stock', 'stock_minimo',
    'imagenes', 'estado', 'id_categorias', 'id_usuarios',
])]
class Producto extends Model
{
    protected $table = 'productos';

    protected $primaryKey = 'id_productos';

    public $timestamps = false;

    protected $appends = ['imagenes_urls'];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'estado' => 'boolean',
            'imagenes' => 'array', // se guarda como JSON con las rutas
        ];
    }

    /** URLs públicas de las imágenes, listas para usar en Vue (<img :src>). */
    protected function imagenesUrls(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::get(
            fn () => collect($this->imagenes ?? [])
                ->map(fn (string $ruta) => Storage::disk('public')->url($ruta))
                ->all()
        );
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categorias', 'id_categorias');
    }

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuarios', 'id_usuarios');
    }
}