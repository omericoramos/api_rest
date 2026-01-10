<?php

namespace App\Http\Resources;

use App\DTO\Auth\LoginResultDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthLoginResource extends JsonResource
{
    private UserResource $userResource;
    public function __construct(private readonly LoginResultDto $loginResult)
    {
        parent::__construct($loginResult->user);
        $this->userResource = new UserResource($loginResult->user);
    }
    public function toArray(Request $request): array
    {
        return [
            'user' => $this->userResource, // vai renderizar como { "data": ... }
            'auth' => $this->loginResult->accessTokenData,
        ];
    }

    public function with($request): array
    {
        return $this->userResource->with($request);
    }
}
