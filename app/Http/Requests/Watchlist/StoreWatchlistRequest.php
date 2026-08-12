<?php

namespace App\Http\Requests\Watchlist;

use App\Enums\Watchlist\WatchlistStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreWatchlistRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tmdb_id'      => ['required', 'integer', 'min:1'],
            'media_type'   => ['required', 'string', 'in:movie,tv'],
            'status'       => ['sometimes', new Enum(WatchlistStatus::class)],
            'title'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'poster_path'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'release_year' => ['sometimes', 'nullable', 'integer', 'min:1888', 'max:2100'],
            'vote_average' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:10'],
        ];
    }
}
