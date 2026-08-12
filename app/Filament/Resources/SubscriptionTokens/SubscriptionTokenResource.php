<?php

namespace App\Filament\Resources\SubscriptionTokens;

use App\Filament\Resources\SubscriptionTokens\Pages\CreateSubscriptionToken;
use App\Filament\Resources\SubscriptionTokens\Pages\EditSubscriptionToken;
use App\Filament\Resources\SubscriptionTokens\Pages\ListSubscriptionTokens;
use App\Filament\Resources\SubscriptionTokens\Schemas\SubscriptionTokenForm;
use App\Filament\Resources\SubscriptionTokens\Tables\SubscriptionTokensTable;
use App\Models\SubscriptionToken;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SubscriptionTokenResource extends Resource
{
    protected static ?string $model = SubscriptionToken::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QrCode;

    protected static ?string $navigationLabel = 'Subscription Tokens';

    public static function form(Schema $schema): Schema
    {
        return SubscriptionTokenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubscriptionTokensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListSubscriptionTokens::route('/'),
            'create' => CreateSubscriptionToken::route('/create'),
            'edit'   => EditSubscriptionToken::route('/{record}/edit'),
        ];
    }
}
