<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['sometimes', 'string', 'max:255'],
            'always_ask'    => ['sometimes', 'boolean'],
            'ask_to_logout' => ['sometimes', 'boolean'],
            'email'         => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user())],
            'birth_date'    => ['sometimes', 'nullable', 'date', 'before:today', 'after:1900-01-01'],
        ];
    }
}
