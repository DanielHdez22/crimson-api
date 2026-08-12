<?php

namespace App\Http\Requests\Auth\Concerns;

use Illuminate\Validation\Rules\Password;

trait HasUserRegistrationRules
{
    /**
     * Mirrors RegisterRequest::rules() for the user-identity fields. RegisterRequest itself
     * is off-limits to modify, so this trait is the shared source for any other registration
     * flow (e.g. RegisterWithTokenRequest) that needs the same name/email/password validation.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function userRegistrationRules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
