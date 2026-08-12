<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Level;
use App\Enums\RoleName;
use App\Models\Level as LevelModel;
use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('uuid')
                    ->label('UUID')
                    ->disabled(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('Leave blank to keep the current password.'),
                DatePicker::make('birth_date'),
                TextInput::make('settings'),
                Toggle::make('always_ask')
                    ->required(),
                Toggle::make('ask_to_logout')
                    ->required(),
                Select::make('default_profile_id')
                    ->relationship(
                        'defaultProfile',
                        'name',
                        modifyQueryUsing: fn (Builder $query, ?User $record) => $record
                            ? $query->where('user_id', $record->id)
                            : $query->whereRaw('1 = 0'),
                    ),
                Select::make('role_id')
                    ->label('Role')
                    ->relationship('role', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Role $record): string => $record->name->getLabel())
                    ->default(fn (): ?int => Role::where('name', RoleName::SUBSCRIBER->value)->value('id'))
                    ->required(),
                Select::make('level_id')
                    ->label('Level')
                    ->relationship('level', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LevelModel $record): string => $record->name->getLabel())
                    ->default(fn (): ?int => LevelModel::where('name', Level::SPINEL->value)->value('id'))
                    ->required(),
            ]);
    }
}
