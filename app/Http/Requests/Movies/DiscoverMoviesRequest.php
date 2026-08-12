<?php

namespace App\Http\Requests\Movies;

use Illuminate\Foundation\Http\FormRequest;

class DiscoverMoviesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'with_genres' => ['nullable', 'string'],
            'sort_by'     => ['nullable', 'string'],
            'page'        => ['nullable', 'integer', 'min:1'],
        ];
    }
}
