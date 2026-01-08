<?php

namespace App\Http\Resources;

use App\DTO\Auth\LoginResultDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthLoginResource extends JsonResource
{
    public function __construct(private readonly LoginResultDto $loginResult)
    {
        parent::__construct($loginResult->user);
    }
    public function toArray(Request $request): array
    {
        return $this->getUserResource()->toArray($request);
    }

    public function with($request): array
    {
        $metaUser = $this->getUserResource()->with($request);

        return array_merge(
            $metaUser,
            [
                'auth' => [
                    'access_token' => $this->loginResult->token,
                    'token_type' => $this->loginResult->tokenType,
                ],
            ]
        );
    }

    private function getUserResource(): UserResource
    {
        return new UserResource($this->loginResult->user);
    }
}
