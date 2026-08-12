<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:30'],
            'is_kids'     => ['required', 'boolean'],
            'avatar_path' => ['nullable', 'string'],
            'settings'    => ['nullable', 'array'],
        ];
    }
}
