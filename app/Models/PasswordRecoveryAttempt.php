<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['correo', 'token_hash', 'expires_at', 'used_at', 'ip_address', 'user_agent'])]
class PasswordRecoveryAttempt extends Model
{
    protected $table = 'password_recovery_attempts';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }
}
