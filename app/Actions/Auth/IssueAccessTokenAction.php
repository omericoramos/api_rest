<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;

class IssueAccessTokenAction
{
    public function execute(User $user, string $deviceName): array
    {
        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => (int) (config('sanctum.expiration', 60) * 60),
        ];
    }
}
