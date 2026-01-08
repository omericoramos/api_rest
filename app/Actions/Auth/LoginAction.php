<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\DTO\Auth\LoginResultDto;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginAction
{
    public function execute(array $userAuth): LoginResultDto
    {
        $user = User::where('email', $userAuth['email'])->first();

        if (!$user || !Hash::check($userAuth['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return new LoginResultDto(user: $user, token: $token);
    }
}
