<?php

namespace App\Actions\CustomList;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Collection;

class GetCustomLists
{
    public function execute(Profile $profile, ?string $search, ?string $sort): Collection
    {
        $query = $profile->customLists()->withCount('items');

        if ($search) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return match ($sort) {
            'name' => $query->orderBy('name')->get(),
            'items' => $query->orderByDesc('items_count')->get(),
            default => $query->orderByDesc('created_at')->get(),
        };
    }
}
