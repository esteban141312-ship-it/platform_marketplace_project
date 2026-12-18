<?php

use App\Http\Middleware\AuthenticateApiToken;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

function apiTokenFor(array $claims): string
{
    $encode = fn (string $value): string => rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    $header = $encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
    $payload = $encode(json_encode($claims, JSON_THROW_ON_ERROR));
    $key = (string) config('app.key');

    if (str_starts_with($key, 'base64:')) {
        $key = base64_decode(substr($key, 7), true);
    }

    $signature = $encode(hash_hmac('sha256', $header.'.'.$payload, $key, true));

    return $header.'.'.$payload.'.'.$signature;
}

beforeEach(function () {
    $this->rolId = DB::table('roles')->insertGetId([
        'nombre' => 'cliente',
        'estado' => true,
    ], 'id_roles');

    $this->usuario = Usuario::create([
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-segura-123',
        'id_roles' => $this->rolId,
    ]);
});

test('devuelve los datos públicos del usuario autenticado', function () {
    $token = apiTokenFor([
        'sub' => $this->usuario->id_usuarios,
        'exp' => now()->addHour()->timestamp,
    ]);

    $this->withToken($token)
        ->getJson('/api/profile')
        ->assertOk()
        ->assertExactJson([
            'id' => $this->usuario->id_usuarios,
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'rol' => 'cliente',
        ]);
});

test('rechaza solicitudes sin token, con token inválido o expirado', function () {
    $this->getJson('/api/profile')
        ->assertUnauthorized();

    $this->withToken('token-invalido')
        ->getJson('/api/profile')
        ->assertUnauthorized();

    $validToken = apiTokenFor([
        'sub' => $this->usuario->id_usuarios,
        'exp' => now()->addHour()->timestamp,
    ]);

    $this->withToken($validToken.'x')
        ->getJson('/api/profile')
        ->assertUnauthorized();

    $expiredToken = apiTokenFor([
        'sub' => $this->usuario->id_usuarios,
        'exp' => now()->subMinute()->timestamp,
    ]);

    $this->withToken($expiredToken)
        ->getJson('/api/profile')
        ->assertUnauthorized();
});

test('limita el acceso a rutas por rol y exige autenticación', function () {
    Route::get('/api/admin-only', fn () => response()->json(['ok' => true]))
        ->middleware([AuthenticateApiToken::class, 'role:administrador']);

    $token = apiTokenFor([
        'sub' => $this->usuario->id_usuarios,
        'exp' => now()->addHour()->timestamp,
    ]);

    $this->getJson('/api/admin-only')
        ->assertUnauthorized();

    $this->withToken($token)
        ->getJson('/api/admin-only')
        ->assertForbidden();

    DB::table('roles')->where('id_roles', $this->rolId)->update(['nombre' => 'administrador']);

    $this->withToken($token)
        ->getJson('/api/admin-only')
        ->assertOk()
        ->assertExactJson(['ok' => true]);

    DB::table('roles')->where('id_roles', $this->rolId)->update(['estado' => false]);

    $this->withToken($token)
        ->getJson('/api/admin-only')
        ->assertForbidden();
});
