<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\RefreshToken;
use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class LogoutAction
{
    public function execute(?User $user, bool $allDevices = false, ?string $refreshTokenPlain = null): void
    {
        if (!$user) {
            return;
        }

        match ($allDevices) {
            true => $this->revokeAllTokens($user),
            false => $this->revokeCurrentToken($user, $refreshTokenPlain),
        };
    }

    private function revokeCurrentToken(User $user, ?string $refreshTokenPlain = null): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {

            $token->delete();

            if ($refreshTokenPlain) {

                $hash = hash('sha256', $refreshTokenPlain);

                RefreshToken::query()
                    ->where('user_id', $user->id)
                    ->where('token_hash', $hash)
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => now()]);
            }
        }
    }
    private function revokeAllTokens(User $user): void
    {
        $user->tokens()->delete();

        $user->refreshTokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }
}
