<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Auth\Concerns\HasUserRegistrationRules;
use Illuminate\Foundation\Http\FormRequest;

class RegisterWithTokenRequest extends FormRequest
{
    use HasUserRegistrationRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            ...static::userRegistrationRules(),
        ];
    }
}
