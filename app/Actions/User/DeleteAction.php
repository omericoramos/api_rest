<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;

class DeleteAction
{
    public function execute(User $user): void
    {
        $user->tokens()->delete();
        $user->delete();
    }
}
