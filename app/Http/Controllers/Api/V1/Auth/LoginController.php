<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Actions\Auth\LoginAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\AuthLoginResource;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginAction $loginAction): AuthLoginResource
    {
        $data = $request->validated();

        $userData = $loginAction->execute(userAuth: $data);

        return new AuthLoginResource($userData);
    }
}
