<?php

namespace App\Filament\Resources\SubscriptionTokens\Schemas;

use App\Enums\Level;
use App\Enums\TokenStatus;
use App\Models\Level as LevelModel;
use App\Models\SubscriptionToken;
use App\Models\SystemSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SubscriptionTokenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('token')
                    ->label('Token')
                    ->disabled()
                    ->dehydrated()
                    ->copyable()
                    ->visibleOn('edit')
                    ->suffixAction(
                        Action::make('regenerateToken')
                            ->label('Regenerate')
                            ->icon(Heroicon::ArrowPath)
                            ->visible(fn (Get $get): bool => $get('status') !== TokenStatus::USED->value)
                            ->action(fn (Set $set) => $set('token', SubscriptionToken::generateToken())),
                    ),
                Select::make('status')
                    ->options(TokenStatus::class)
                    ->live()
                    ->visibleOn('edit'),
                Select::make('level_id')
                    ->label('Level')
                    ->relationship('level', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LevelModel $record): string => $record->name->getLabel())
                    ->default(fn (): ?int => LevelModel::where('name', Level::SPINEL->value)->value('id'))
                    ->required(),
                DateTimePicker::make('expires_at')
                    ->helperText(fn (): string => ($defaultExpiryDays = SystemSetting::current()->invite_token_default_expiry_days) !== null
                        ? "Leave blank to default to {$defaultExpiryDays} day(s) from creation."
                        : 'Leave blank for a token that never expires.'),
                Placeholder::make('used_by')
                    ->label('Used By')
                    ->visibleOn('edit')
                    ->visible(fn (?SubscriptionToken $record): bool => filled($record?->used_by))
                    ->content(fn (?SubscriptionToken $record): string => $record?->usedBy
                        ? "{$record->usedBy->name} ({$record->usedBy->email})"
                        : '—'),
                Placeholder::make('used_at')
                    ->label('Used At')
                    ->visibleOn('edit')
                    ->visible(fn (?SubscriptionToken $record): bool => filled($record?->used_by))
                    ->content(fn (?SubscriptionToken $record): string => $record?->used_at?->toDayDateTimeString() ?? '—'),
            ]);
    }
}
