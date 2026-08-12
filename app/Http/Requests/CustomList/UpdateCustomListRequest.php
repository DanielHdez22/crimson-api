<?php

namespace App\Http\Requests\CustomList;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'color'       => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'tags'        => ['nullable', 'array', 'max:4'],
            'tags.*'      => ['string', 'max:50'],
        ];
    }
}
