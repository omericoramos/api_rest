<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LogoutRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LogoutController extends Controller
{
    public function __construct(
        private LogoutAction $logoutAction
    ) {}
    public function logout(LogoutRequest $request): Response
    {
        $this->logoutAction->execute(
            user: $request->user(),
            allDevices: false,
            refreshTokenPlain: $request->validated('refresh_token'),
        );

        return response()->noContent();
    }

    public function logoutAll(Request $request)
    {
        $this->logoutAction->execute(user: $request->user(), allDevices: true);
        return response()->noContent();
    }
}
