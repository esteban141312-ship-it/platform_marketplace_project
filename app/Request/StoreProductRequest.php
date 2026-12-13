<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /** Solo el propietario (vendedor) puede crear productos -> 403 si no. */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Producto::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            // Debe ser una de las 5 categorías predefinidas (tabla categorias)
            'id_categorias' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id_categorias')->where('estado', true),
            ],
            'precio' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['nullable', 'integer', 'min:0'],
            'imagenes' => ['nullable', 'array', 'max:5'],
            'imagenes.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'id_categorias.required' => 'La categoría es obligatoria.',
            'id_categorias.exists' => 'La categoría seleccionada no es válida.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.gt' => 'El precio debe ser mayor a cero.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.min' => 'El stock debe ser mayor o igual a cero.',
            'imagenes.max' => 'Puedes subir máximo 5 imágenes.',
            'imagenes.*.image' => 'Cada imagen debe ser un archivo de imagen válido.',
            'imagenes.*.mimes' => 'Las imágenes deben ser JPG, PNG o WEBP.',
            'imagenes.*.max' => 'Cada imagen no puede pesar más de 2 MB.',
        ];
    }
}

/*
este archivo valida cada criterio y devuelve 403 si el usuario no es vendedor:

Nombre: obligatorio, mínimo 3 caracteres.
Categoría: obligatoria y debe existir en la tabla categorias, es decir, una de las 5 del seeder.
Precio: mayor a cero (gt:0).
Stock: mayor o igual a cero (min:0).
Imágenes: opcionales, hasta 5 archivos JPG, PNG o WEBP de máximo 2 MB cada uno.
*/