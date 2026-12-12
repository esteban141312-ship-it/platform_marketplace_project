<?php

namespace App\Services;

use App\Mail\PasswordRecoveryMail;
use App\Models\Usuario;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendPasswordRecovery(Usuario $usuario, string $token): void
    {
        $url = rtrim((string) config('app.url'), '/').'/reset-password'
            .'?correo='.rawurlencode($usuario->correo)
            .'&token='.rawurlencode($token);

        Mail::to($usuario->correo)->send(new PasswordRecoveryMail($url));
    }
}
