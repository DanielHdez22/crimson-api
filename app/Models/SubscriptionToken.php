<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Enums\TokenStatus;
use App\Models\Traits\HasUuid;
use App\Models\Traits\RouteByUuid;
use Database\Factories\SubscriptionTokenFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionToken extends Model
{
    /** @use HasFactory<SubscriptionTokenFactory> */
    use HasFactory, HasUuid, RouteByUuid;

    protected $fillable = [
        'uuid',
        'token',
        'status',
        'role_id',
        'level_id',
        'created_by',
        'used_by',
        'used_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'status'     => TokenStatus::class,
            'used_at'    => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $subscriptionToken): void {
            $subscriptionToken->token ??= static::generateToken();
            $subscriptionToken->status ??= TokenStatus::PENDING;
            // Tokens are only ever created from the Filament admin panel, which authenticates on the 'admin' guard.
            $subscriptionToken->created_by ??= auth('admin')->id();
            $subscriptionToken->role_id ??= Role::where('name', RoleName::SUBSCRIBER->value)->value('id');

            if ($subscriptionToken->expires_at === null && ($defaultExpiryDays = SystemSetting::current()->invite_token_default_expiry_days) !== null) {
                $subscriptionToken->expires_at = now()->addDays($defaultExpiryDays);
            }
        });
    }

    public static function generateToken(): string
    {
        do {
            $token = collect(range(1, 4))
                ->map(fn () => static::randomSegment())
                ->implode('-');
        } while (static::where('token', $token)->exists());

        return $token;
    }

    private static function randomSegment(): string
    {
        // Excludes visually ambiguous characters (0/O, 1/I) since this is meant to be typed by hand.
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $lastIndex = strlen($alphabet) - 1;

        $segment = '';

        for ($i = 0; $i < 4; $i++) {
            $segment .= $alphabet[random_int(0, $lastIndex)];
        }

        return $segment;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isUsable(): bool
    {
        return $this->status === TokenStatus::PENDING && ! $this->isExpired();
    }
}
