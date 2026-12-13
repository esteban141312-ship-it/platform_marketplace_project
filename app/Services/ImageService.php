<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    private const DISK = 'public';

    /**
     * Guarda las imágenes en storage/app/public/productos
     *
     * @param  array<int, UploadedFile>  $archivos
     * @return array<int, string> rutas relativas guardadas
     */
    public function guardarVarias(array $archivos, string $carpeta = 'productos'): array
    {
        return collect($archivos)
            ->map(fn (UploadedFile $archivo) => $archivo->store($carpeta, self::DISK))
            ->all();
    }

    /** @param  array<int, string>  $rutas */
    public function eliminar(array $rutas): void
    {
        Storage::disk(self::DISK)->delete($rutas);
    }
}