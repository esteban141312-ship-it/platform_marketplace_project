<?php

use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $roleId = DB::table('roles')->insertGetId([
        'nombre' => 'cliente',
        'estado' => true,
    ], 'id_roles');

    $this->usuario = Usuario::create([
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-segura-123',
        'id_roles' => $roleId,
    ]);
});

test('inicia sesión, genera un JWT firmado y registra el último acceso', function () {
    $response = $this->postJson('/api/login', [
        'correo' => 'ANA@example.com',
        'contrasena' => 'clave-segura-123',
    ]);

    $response->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.id', $this->usuario->id_usuarios)
        ->assertJsonPath('user.correo', 'ana@example.com')
        ->assertJsonPath('user.nombre', 'Ana Pérez')
        ->assertJsonStructure(['access_token', 'expires_in']);

    $token = $response->json('access_token');
    [$encodedHeader, $encodedPayload, $encodedSignature] = explode('.', $token);
    $signingInput = $encodedHeader.'.'.$encodedPayload;
    $secret = base64_decode(substr((string) config('app.key'), 7), true);
    $signature = rtrim(strtr(base64_encode(hash_hmac('sha256', $signingInput, $secret, true)), '+/', '-_'), '=');
    $payload = json_decode(base64_decode(strtr($encodedPayload, '-_', '+/')), true, flags: JSON_THROW_ON_ERROR);

    expect($encodedSignature)->toBe($signature)
        ->and($payload['sub'])->toBe((string) $this->usuario->id_usuarios)
        ->and($payload['correo'])->toBe('ana@example.com')
        ->and($payload['nombre'])->toBe('Ana Pérez')
        ->and($payload['id_roles'])->toBe($this->usuario->id_roles)
        ->and($payload['exp'])->toBeGreaterThan($payload['iat'])
        ->and($this->usuario->refresh()->fecha_ultimo_acceso)->not->toBeNull();
});

test('rechaza credenciales incorrectas sin registrar un acceso', function () {
    $this->postJson('/api/login', [
        'correo' => 'ana@example.com',
        'contrasena' => 'incorrecta',
    ])->assertUnauthorized()
        ->assertJsonPath('message', 'Credenciales incorrectas.');

    expect($this->usuario->refresh()->fecha_ultimo_acceso)->toBeNull();
});

test('rechaza una cuenta inactiva solo después de validar la contraseña', function () {
    $this->usuario->forceFill(['estado' => false])->save();

    $this->postJson('/api/login', [
        'correo' => 'ana@example.com',
        'contrasena' => 'incorrecta',
    ])->assertUnauthorized();

    $this->postJson('/api/login', [
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-segura-123',
    ])->assertForbidden()
        ->assertJsonPath('message', 'La cuenta está inactiva o suspendida.');

    expect($this->usuario->refresh()->fecha_ultimo_acceso)->toBeNull();
});

test('valida los campos del formulario de inicio de sesión', function () {
    $this->postJson('/api/login', [
        'correo' => 'correo-invalido',
        'contrasena' => '',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['correo', 'contrasena']);
});
