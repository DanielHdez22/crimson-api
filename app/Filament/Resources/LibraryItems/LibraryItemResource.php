<?php

namespace App\Filament\Resources\LibraryItems;

use App\Filament\Resources\LibraryItems\Pages\CreateLibraryItem;
use App\Filament\Resources\LibraryItems\Pages\EditLibraryItem;
use App\Filament\Resources\LibraryItems\Pages\ListLibraryItems;
use App\Filament\Resources\LibraryItems\Schemas\LibraryItemForm;
use App\Filament\Resources\LibraryItems\Tables\LibraryItemsTable;
use App\Models\LibraryItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LibraryItemResource extends Resource
{
    protected static ?string $model = LibraryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::RectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LibraryItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibraryItemsTable::configure($table);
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
            'index'  => ListLibraryItems::route('/'),
            'create' => CreateLibraryItem::route('/create'),
            'edit'   => EditLibraryItem::route('/{record}/edit'),
        ];
    }
}
