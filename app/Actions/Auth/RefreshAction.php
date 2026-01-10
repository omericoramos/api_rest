<?php

namespace App\Actions\Auth;

use App\Models\RefreshToken;
use Illuminate\Auth\AuthenticationException;

class RefreshAction
{
    public function __construct(
        private readonly IssueAccessTokenAction $issueAccessTokenAction,
        private readonly RotateRefreshTokenAction $rotateRefreshTokenAction,
    ) {}

    public function execute(string $refreshTokenPlain, string $deviceName): array
    {
        $hash = hash('sha256', $refreshTokenPlain);

        $refresh = RefreshToken::query()
            ->where('token_hash', $hash)
            ->where('device_name', $deviceName)
            ->valid()
            ->first();

        if (! $refresh) {
            throw new AuthenticationException('Invalid refresh token.');
        }

        $access = $this->issueAccessTokenAction->execute($refresh->user, $deviceName);
        $rotated = $this->rotateRefreshTokenAction->execute($refresh);

        return [
            'auth' => [
                ...$access,
                'refresh_token' => $rotated['refresh_token'],
                'refresh_expires_in' => $rotated['refresh_expires_in'],
            ],
        ];
    }
}
