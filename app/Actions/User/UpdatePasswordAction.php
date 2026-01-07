<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;

class UpdatePasswordAction
{
    public function execute(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();
        return $user->refresh();
    }
}
