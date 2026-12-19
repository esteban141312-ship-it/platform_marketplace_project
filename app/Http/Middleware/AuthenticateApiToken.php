<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use JsonException;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $claims = $this->decodeToken($request->bearerToken());

        if ($claims === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $usuario = Usuario::query()
            ->where('id_usuarios', $claims['sub'])
            ->where('estado', true)
            ->first();

        if ($usuario === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->attributes->set('authenticated_user', $usuario);

        return $next($request);
    }

    /**
     * @return array{sub: int}|null
     */
    private function decodeToken(?string $token): ?array
    {
        if ($token === null) {
            return null;
        }

        $parts = explode('.', $token);

        if (count($parts) !== 3 || in_array('', $parts, true)) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $signature] = $parts;
        $header = $this->decodeSegment($encodedHeader);
        $payload = $this->decodeSegment($encodedPayload);

        if ($header === null || $payload === null) {
            return null;
        }

        try {
            $headerData = json_decode($header, true, flags: JSON_THROW_ON_ERROR);
            $claims = json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        if (! is_array($headerData)
            || ($headerData['alg'] ?? null) !== 'HS256'
            || ! is_array($claims)) {
            return null;
        }

        $subject = $claims['sub'] ?? null;

        if (is_string($subject) && preg_match('/\A[1-9][0-9]*\z/', $subject) === 1) {
            $subject = filter_var($subject, FILTER_VALIDATE_INT);
        }

        if (! is_int($subject)
            || $subject < 1
            || ! is_int($claims['exp'] ?? null)
            || $claims['exp'] <= time()) {
            return null;
        }

        $key = (string) config('app.key');

        if (str_starts_with($key, 'base64:')) {
            $decodedKey = base64_decode(substr($key, 7), true);

            if ($decodedKey === false) {
                return null;
            }

            $key = $decodedKey;
        }

        if ($key === '') {
            return null;
        }

        $expectedSignature = $this->encodeSegment(
            hash_hmac('sha256', $encodedHeader.'.'.$encodedPayload, $key, true),
        );

        if (! hash_equals($expectedSignature, $signature)) {
            return null;
        }

        return ['sub' => $subject];
    }

    private function decodeSegment(string $segment): ?string
    {
        if (preg_match('/\A[A-Za-z0-9_-]+\z/', $segment) !== 1) {
            return null;
        }

        $decoded = base64_decode(
            strtr($segment, '-_', '+/').str_repeat('=', (4 - strlen($segment) % 4) % 4),
            true,
        );

        return $decoded === false ? null : $decoded;
    }

    private function encodeSegment(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
