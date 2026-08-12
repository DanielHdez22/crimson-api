<?php

namespace App\Actions\User;

use App\Models\User;

class CreateUser
{
    public function execute(array $data): User
    {
        return User::create($data);
    }
}
