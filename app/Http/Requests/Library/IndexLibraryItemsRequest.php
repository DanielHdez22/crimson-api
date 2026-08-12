<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class IndexLibraryItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filter.media_type'  => ['sometimes', 'string', 'in:movie,tv'],
            'filter.genre_ids'   => ['sometimes', 'array'],
            'filter.genre_ids.*' => ['integer'],
            'sort'               => ['sometimes', 'string'],
            'search'             => ['sometimes', 'string', 'max:255'],
            'per_page'           => ['sometimes', 'integer', 'min:1', 'max:500'],
            'page'               => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
