<?php

namespace App\Services;

use App\Models\Usuario;
use JsonException;
use RuntimeException;

class SessionService
{
    /**
     * @return array{access_token: string, expires_in: int}
     *
     * @throws JsonException
     */
    public function createToken(Usuario $usuario): array
    {
        $issuedAt = now()->timestamp;
        $ttl = filter_var(config('services.jwt.ttl'), FILTER_VALIDATE_INT);

        if ($ttl === false || $ttl < 1) {
            throw new RuntimeException('La duración configurada para JWT_TTL debe ser un entero positivo.');
        }

        $expiresAt = $issuedAt + ($ttl * 60);
        $header = $this->base64UrlEncode(json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));
        $payload = $this->base64UrlEncode(json_encode([
            'iss' => config('app.url'),
            'sub' => (string) $usuario->id_usuarios,
            'correo' => $usuario->correo,
            'nombre' => $usuario->nombre,
            'id_roles' => $usuario->id_roles,
            'iat' => $issuedAt,
            'exp' => $expiresAt,
            'jti' => bin2hex(random_bytes(16)),
        ], JSON_THROW_ON_ERROR));
        $signingInput = $header.'.'.$payload;
        $signature = hash_hmac('sha256', $signingInput, $this->signingKey(), true);

        return [
            'access_token' => $signingInput.'.'.$this->base64UrlEncode($signature),
            'expires_in' => $ttl * 60,
        ];
    }

    private function signingKey(): string
    {
        $secret = config('services.jwt.secret') ?: config('app.key');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('Configura JWT_SECRET o APP_KEY para firmar los tokens.');
        }

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);

            if ($decoded === false) {
                throw new RuntimeException('La clave configurada para firmar JWT no es válida.');
            }

            $secret = $decoded;
        }

        if (strlen($secret) < 32) {
            throw new RuntimeException('La clave para firmar JWT debe tener al menos 32 bytes.');
        }

        return $secret;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
