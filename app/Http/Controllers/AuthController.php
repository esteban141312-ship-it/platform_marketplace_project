<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Usuario;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use LogicException;

class AuthController extends Controller
{
    public function profile(ProfileRequest $request, AuthService $authService): JsonResponse
    {
        $usuario = $request->attributes->get('authenticated_user');

        if (! $usuario instanceof Usuario) {
            throw new LogicException('El middleware de autenticación no adjuntó un usuario.');
        }

        return response()->json($authService->profileFor($usuario));
    }
}
