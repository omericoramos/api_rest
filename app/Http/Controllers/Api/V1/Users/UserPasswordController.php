<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserPasswordRequest;
use App\Models\User;
use App\Actions\User\UpdatePasswordAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class UserPasswordController extends Controller
{
    public function __invoke(UpdateUserPasswordRequest $request, User $user, UpdatePasswordAction $updatePasswordAction): JsonResponse
    {
        Gate::authorize('updatePassword', $user);

        $updatePasswordAction->execute($user, $request->validated());
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
