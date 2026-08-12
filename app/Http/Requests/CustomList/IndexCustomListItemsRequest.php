<?php

namespace App\Http\Requests\CustomList;

use Illuminate\Foundation\Http\FormRequest;

class IndexCustomListItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'search'   => ['sometimes', 'string', 'max:255'],
        ];
    }
}
