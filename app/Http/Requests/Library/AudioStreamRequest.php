<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class AudioStreamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_time' => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
