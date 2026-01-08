<?php

declare(strict_types=1);

namespace App\DTO\Auth;

use App\Models\User;

final readonly class LoginResultDto
{
    public function __construct(
        public readonly User $user,
        public readonly string $token,
        public readonly string $tokenType = 'Bearer',
    ) {}
}
