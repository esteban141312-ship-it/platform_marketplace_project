<?php

use Database\Seeders\RolesSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed(RolesSeeder::class);
});

test('registra un usuario y almacena la contraseña cifrada', function () {
    $response = $this->from('/registro')->post(route('registro.store'), [
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-segura-123',
        'contrasena_confirmation' => 'clave-segura-123',
    ]);

    $usuario = DB::table('usuarios')->where('correo', 'ana@example.com')->first();

    $response->assertRedirect('/registro')
        ->assertSessionHas('success');

    expect($usuario)->not->toBeNull()
        ->and($usuario->nombre)->toBe('Ana Pérez')
        ->and(Hash::check('clave-segura-123', $usuario->contrasena))->toBeTrue()
        ->and(DB::table('roles')->where('id_roles', $usuario->id_roles)->value('nombre'))->toBe('cliente');
});

test('rechaza correos duplicados y contraseñas que no coinciden', function () {
    DB::table('usuarios')->insert([
        'nombre' => 'Usuario existente',
        'correo' => 'ana@example.com',
        'contrasena' => Hash::make('clave-segura-123'),
        'id_roles' => DB::table('roles')->where('nombre', 'cliente')->value('id_roles'),
    ]);

    $response = $this->from('/registro')->post(route('registro.store'), [
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-segura-123',
        'contrasena_confirmation' => 'otra-clave-segura',
    ]);

    $response->assertRedirect('/registro')
        ->assertSessionHasErrors(['correo', 'contrasena']);

    expect(DB::table('usuarios')->count())->toBe(1);
});
