<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductService
{
    public function __construct(private readonly ImageService $imagenes) {}

    /**
     * @param  array<string, mixed>  $datos  datos ya validados
     */
    public function crear(array $datos, Usuario $propietario): Producto
    {
        $rutas = $this->imagenes->guardarVarias($datos['imagenes'] ?? []);

        try {
            return DB::transaction(fn () => Producto::create([
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'] ?? null,
                'precio' => $datos['precio'],
                'stock' => $datos['stock'],
                'stock_minimo' => $datos['stock_minimo'] ?? 5,
                'imagenes' => $rutas,
                'id_categorias' => $datos['id_categorias'],
                'id_usuarios' => $propietario->getKey(),
            ])->load('categoria'));
        } catch (Throwable $e) {
            // Si falla el guardado, no dejamos imágenes huérfanas en disco.
            $this->imagenes->eliminar($rutas);
            throw $e;
        }
    }
}