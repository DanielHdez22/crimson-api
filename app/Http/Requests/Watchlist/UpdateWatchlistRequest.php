<?php

namespace App\Http\Requests\Watchlist;

use App\Enums\Watchlist\WatchlistStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateWatchlistRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(WatchlistStatus::class)],
        ];
    }
}
