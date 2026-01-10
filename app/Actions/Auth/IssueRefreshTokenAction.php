<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Support\Str;

class IssueRefreshTokenAction
{
    public function execute(User $user, ?string $deviceName = null, ?int $days = null): array
    {
        $days ??= (int) config('auth_refresh.refresh_token_days', 14);

        $plain = Str::random(64);
        $hash = hash('sha256', $plain);

        $model = RefreshToken::query()->create([
            'user_id' => $user->id,
            'token_hash' => $hash,
            'device_name' => $deviceName,
            'expires_at' => now()->addDays($days),
            'revoked_at' => null,
        ]);

        return [
            'refresh_token' => $plain,
            'refresh_expires_in' => now()->diffInSeconds($model->expires_at),
            'model' => $model,
        ];
    }
}
