<?php

namespace App\Actions\Auth;

use App\Models\RefreshToken;
use Illuminate\Support\Facades\DB;

class RotateRefreshTokenAction
{
    public function __construct(
        private readonly IssueRefreshTokenAction $issueRefreshTokenAction,
    ) {}

    public function execute(RefreshToken $current): array
    {
        return DB::transaction(function () use ($current) {
            $current->refresh(); // garantir estado atual
            $current->revoke();

            return $this->issueRefreshTokenAction->execute(
                user: $current->user,
                deviceName: $current->device_name,
            );
        });
    }
}
