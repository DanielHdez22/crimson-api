<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\User\UpdateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdatePasswordRequest;
use Illuminate\Http\JsonResponse;

class PasswordController extends Controller
{
    public function __construct(private UpdateUser $updateUser) {}

    public function __invoke(UpdatePasswordRequest $request): JsonResponse
    {
        $this->updateUser->execute($request->user(), [
            'password' => $request->validated('password'),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Password updated.',
        ]);
    }
}
