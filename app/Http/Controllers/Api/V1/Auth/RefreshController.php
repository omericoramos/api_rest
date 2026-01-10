<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Actions\Auth\RefreshAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RefreshRequest;
use Illuminate\Http\JsonResponse;

class RefreshController extends Controller
{
    public function __construct(
        private readonly RefreshAction $refreshAction,
    ) {}

    public function __invoke(RefreshRequest $request): JsonResponse
    {
        $result = $this->refreshAction->execute(
            refreshTokenPlain: (string) $request->validated('refresh_token'),
            deviceName: (string) $request->validated('device_name'),
        );

        return response()->json([
            'data' => [
                'auth' => $result['auth'],
            ],
        ]);
    }
}
