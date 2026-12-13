<?php

use App\Models\Usuario;
use Database\Seeders\CategoriasSeeder;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed([RolesSeeder::class, CategoriasSeeder::class]);
    Storage::fake('public');
});

function usuarioConRol(string $rol): Usuario
{
    return Usuario::create([
        'nombre' => $rol,
        'correo' => "$rol@example.com",
        'contrasena' => 'clave-segura-123',
        'id_roles' => DB::table('roles')->where('nombre', $rol)->value('id_roles'),
    ])->fresh();
}

function datosValidos(array $extra = []): array
{
    return array_merge(['nombre' => 'Mouse gamer', 'id_categorias' => 1, 'precio' => 49.9, 'stock' => 0], $extra);
}

test('un invitado recibe 401', function () {
    $this->postJson('/api/products', datosValidos())->assertUnauthorized();
});

test('solo el propietario (vendedor) puede crear productos', function () {
    $this->actingAs(usuarioConRol('cliente'))
        ->postJson('/api/products', datosValidos())->assertForbidden();
});

test('el vendedor crea un producto con imágenes', function () {
    $vendedor = usuarioConRol('vendedor');

    $this->actingAs($vendedor)->postJson('/api/products', datosValidos([
        'imagenes' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')],
    ]))->assertCreated();

    $producto = DB::table('productos')->first();
    expect($producto->id_usuarios)->toBe($vendedor->id_usuarios);
    foreach (json_decode($producto->imagenes) as $ruta) {
        Storage::disk('public')->assertExists($ruta);
    }
});

test('valida los campos', function (array $cambio, string $campo) {
    $this->actingAs(usuarioConRol('vendedor'))
        ->postJson('/api/products', datosValidos($cambio))
        ->assertUnprocessable()->assertJsonValidationErrors($campo);
})->with([
    'nombre vacío' => [['nombre' => ''], 'nombre'],
    'nombre de 2 letras' => [['nombre' => 'ab'], 'nombre'],
    'sin categoría' => [['id_categorias' => null], 'id_categorias'],
    'categoría inexistente' => [['id_categorias' => 99], 'id_categorias'],
    'precio cero' => [['precio' => 0], 'precio'],
    'precio negativo' => [['precio' => -5], 'precio'],
    'stock negativo' => [['stock' => -1], 'stock'],
]);

test('rechaza archivos que no son imágenes', function () {
    $this->actingAs(usuarioConRol('vendedor'))->postJson('/api/products', datosValidos([
        'imagenes' => [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')],
    ]))->assertJsonValidationErrors('imagenes.0');
});