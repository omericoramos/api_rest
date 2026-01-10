<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\DTO\Auth\LoginResultDto;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginAction
{
    public function __construct(
        private readonly IssueAccessTokenAction $issueAccessTokenAction,
        private readonly IssueRefreshTokenAction $issueRefreshTokenAction,
    ) {}
    public function execute(array $userAuth): LoginResultDto
    {
        $user = User::where('email', $userAuth['email'])->first();

        if (!$user || !Hash::check($userAuth['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $deviceName = (string) ($userAuth['device_name'] ?? 'web');

        $access = $this->issueAccessTokenAction->execute($user, $deviceName);
        $refresh = $this->issueRefreshTokenAction->execute($user, $deviceName);

        $accessTokenData = [
            ...$access,
            'refresh_token' => $refresh['refresh_token'],
            'refresh_expires_in' => $refresh['refresh_expires_in'],
        ];

        return new LoginResultDto(user: $user, accessTokenData: $accessTokenData);
    }
}
