<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\PasswordRecoveryAttempt;
use App\Services\AuthService;
use App\Services\MailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PasswordRecoveryController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly MailService $mailService,
    ) {
    }

    public function forgot(ForgotPasswordRequest $request): JsonResponse
    {
        $correo = mb_strtolower(trim($request->validated('correo')));
        $usuario = $this->authService->findByEmail($correo);

        $attempt = PasswordRecoveryAttempt::create([
            'correo' => $correo,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($usuario !== null) {
            $token = Str::random(64);

            $attempt->forceFill([
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addHours(24),
            ])->save();

            $this->mailService->sendPasswordRecovery($usuario, $token);
        }

        return response()->json([
            'message' => 'Si el correo existe, recibirás instrucciones de recuperación.',
        ]);
    }

    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $correo = mb_strtolower(trim($validated['correo']));
        $tokenHash = hash('sha256', $validated['token']);

        $attempt = PasswordRecoveryAttempt::query()
            ->where('correo', $correo)
            ->where('token_hash', $tokenHash)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($attempt === null) {
            return response()->json([
                'message' => 'El enlace de recuperación no es válido o ha expirado.',
                'errors' => ['token' => ['Token inválido o expirado.']],
            ], 422);
        }

        $usuario = $this->authService->findByEmail($correo);

        if ($usuario === null) {
            return response()->json([
                'message' => 'El enlace de recuperación no es válido.',
                'errors' => ['token' => ['Token inválido.']],
            ], 422);
        }

        DB::transaction(function () use ($attempt, $usuario, $correo, $validated): void {
            $this->authService->updatePassword($usuario, $validated['contrasena']);

            $attempt->forceFill(['used_at' => now()])->save();
            PasswordRecoveryAttempt::query()
                ->where('correo', $correo)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);
        });

        return response()->json([
            'message' => 'Contraseña restablecida correctamente.',
        ]);
    }
}
