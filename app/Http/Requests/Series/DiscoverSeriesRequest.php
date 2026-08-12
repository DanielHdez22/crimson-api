<?php

namespace App\Http\Requests\Series;

use Illuminate\Foundation\Http\FormRequest;

class DiscoverSeriesRequest extends FormRequest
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
