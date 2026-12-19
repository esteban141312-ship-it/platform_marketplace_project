<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use App\Services\SessionService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly SessionService $sessionService,
    ) {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $correo = mb_strtolower(trim($validated['correo']));
        $usuario = $this->authService->findForLogin($correo);

        if ($usuario === null || ! $this->authService->verifyPassword($usuario, $validated['contrasena'])) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        if (! $usuario->estado) {
            return response()->json([
                'message' => 'La cuenta está inactiva o suspendida.',
            ], 403);
        }

        $token = $this->sessionService->createToken($usuario);
        $this->authService->recordLastAccess($usuario);

        return response()->json([
            'message' => 'Inicio de sesión correcto.',
            'access_token' => $token['access_token'],
            'token_type' => 'Bearer',
            'expires_in' => $token['expires_in'],
            'user' => [
                'id' => $usuario->id_usuarios,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'id_roles' => $usuario->id_roles,
            ],
        ]);
    }
}
