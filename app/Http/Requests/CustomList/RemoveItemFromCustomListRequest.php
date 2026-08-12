<?php

namespace App\Http\Requests\CustomList;

use Illuminate\Foundation\Http\FormRequest;

class RemoveItemFromCustomListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tmdb_id'    => ['required', 'integer'],
            'media_type' => ['required', 'in:movie,tv'],
        ];
    }
}
