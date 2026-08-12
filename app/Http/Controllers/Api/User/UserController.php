<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\User\UpdateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request): UserResource
    {
        return UserResource::make($request->user()->load('profiles', 'defaultProfile', 'level', 'role'))
            ->additional(['status' => 'success']);
    }

    public function update(UpdateUserRequest $request, UpdateUser $updateUser): UserResource
    {
        $user = $updateUser->execute($request->user(), $request->validated());

        return UserResource::make($user->load('profiles', 'defaultProfile', 'level', 'role'))
            ->additional(['status' => 'success']);
    }
}
