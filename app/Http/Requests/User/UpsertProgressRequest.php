<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpsertProgressRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file_path'    => ['required', 'string', 'max:1024'],
            'season'       => ['nullable', 'integer', 'min:1'],
            'episode'      => ['nullable', 'integer', 'min:1'],
            'current_time' => ['required', 'numeric', 'min:0'],
            'duration'     => ['required', 'numeric', 'min:0'],
        ];
    }
}
