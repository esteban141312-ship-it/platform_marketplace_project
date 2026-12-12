<?php

use App\Mail\PasswordRecoveryMail;
use App\Models\Usuario;
use App\Models\PasswordRecoveryAttempt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $clienteRoleId = DB::table('roles')->insertGetId([
        'nombre' => 'cliente',
        'estado' => true,
    ], 'id_roles');

    $this->usuario = Usuario::create([
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'contrasena' => 'clave-original-123',
        'id_roles' => $clienteRoleId,
    ]);
});

test('solicita recuperación para una cuenta registrada y registra el token', function () {
    Mail::fake();

    $response = $this->postJson('/api/forgot-password', [
        'correo' => 'ana@example.com',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['message']);

    $attempt = PasswordRecoveryAttempt::where('correo', 'ana@example.com')->first();

    expect($attempt)->not->toBeNull()
        ->and($attempt->token_hash)->toHaveLength(64)
        ->and($attempt->expires_at->greaterThan(now()->addHours(23)))->toBeTrue();

    Mail::assertSent(PasswordRecoveryMail::class, function (PasswordRecoveryMail $mail) {
        return str_contains($mail->resetUrl, 'token=');
    });
});

test('no revela si un correo no está registrado', function () {
    Mail::fake();

    $response = $this->postJson('/api/forgot-password', [
        'correo' => 'desconocido@example.com',
    ]);

    $response->assertOk();

    expect(PasswordRecoveryAttempt::where('correo', 'desconocido@example.com')->exists())->toBeTrue();
    Mail::assertNothingSent();
});

test('restablece la contraseña con un token válido', function () {
    Mail::fake();

    $this->postJson('/api/forgot-password', [
        'correo' => 'ana@example.com',
    ])->assertOk();

    $attempt = PasswordRecoveryAttempt::where('correo', 'ana@example.com')->first();
    $tokenHash = $attempt->token_hash;

    $token = null;
    Mail::assertSent(PasswordRecoveryMail::class, function (PasswordRecoveryMail $mail) use (&$token, $tokenHash) {
        parse_str(parse_url($mail->resetUrl, PHP_URL_QUERY), $query);
        $token = $query['token'] ?? null;

        return $token !== null && hash('sha256', $token) === $tokenHash;
    });

    $response = $this->postJson('/api/reset-password', [
        'correo' => 'ana@example.com',
        'token' => $token,
        'contrasena' => 'nueva-clave-segura-123',
        'contrasena_confirmation' => 'nueva-clave-segura-123',
    ]);

    $response->assertOk();

    $this->usuario->refresh();
    expect(Hash::check('nueva-clave-segura-123', $this->usuario->contrasena))->toBeTrue()
        ->and($attempt->refresh()->used_at)->not->toBeNull();
});

test('rechaza tokens vencidos y contraseñas que no cumplen la validación', function () {
    PasswordRecoveryAttempt::create([
        'correo' => 'ana@example.com',
        'token_hash' => hash('sha256', 'token-vencido'),
        'expires_at' => now()->subMinute(),
    ]);

    $this->postJson('/api/reset-password', [
        'correo' => 'ana@example.com',
        'token' => 'token-vencido',
        'contrasena' => 'nueva-clave-segura-123',
        'contrasena_confirmation' => 'nueva-clave-segura-123',
    ])->assertStatus(422);

    $this->postJson('/api/reset-password', [
        'correo' => 'ana@example.com',
        'token' => 'token-invalido',
        'contrasena' => 'corta',
        'contrasena_confirmation' => 'otra',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['contrasena']);
});
