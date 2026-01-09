<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class LogoutAction
{
    public function execute(?User $user, bool $allDevices = false): void
    {
        if (!$user) {
            return;
        }

        match ($allDevices) {
            true => $this->revokeAllTokens($user),
            false => $this->revokeCurrentToken($user),
        };
    }

    private function revokeCurrentToken(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }
    private function revokeAllTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
