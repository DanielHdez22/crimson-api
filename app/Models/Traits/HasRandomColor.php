<?php

namespace App\Models\Traits;

use Illuminate\Support\Str;

trait HasRandomColor
{
    protected static function bootHasRandomColor(): void
    {
        static::creating(function ($model) {
            if (empty($model->color)) {
                $model->color = self::generateRandomColor();
            }
        });
    }

    public static function generateRandomColor(): string
    {
        return '#' . dechex(mt_rand(0, 0xFFFFFF));
    }
}
