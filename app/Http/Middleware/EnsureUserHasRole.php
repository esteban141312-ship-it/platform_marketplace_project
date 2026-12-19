<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function __construct(private readonly AuthService $authService) {}

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->attributes->get('authenticated_user');

        if (! $usuario instanceof Usuario) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! $this->authService->hasAnyRole($usuario, $roles)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return $next($request);
    }
}
