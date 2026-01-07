<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StoreAction
{
    public function execute(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        unset($data['password_confirmation']);
        return User::create($data);
    }
}
