<?php

namespace App\Filament\Resources\LibraryItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LibraryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('folder_path')
                    ->label('Folder')
                    ->disabled(),
                Select::make('media_type')
                    ->options(['tv' => 'TV', 'movie' => 'Movie'])
                    ->required(),
                TextInput::make('tmdb_id')
                    ->label('TMDB ID')
                    ->helperText('Look up the correct show on themoviedb.org and paste its numeric ID here, then use "Refresh from TMDB" to pull the rest of the fields.')
                    ->required()
                    ->numeric(),
                TextInput::make('match_confidence')
                    ->label('Match confidence')
                    ->disabled()
                    ->numeric()
                    ->suffix('%'),
                TextInput::make('title')
                    ->disabled(),
                TextInput::make('poster_path')
                    ->disabled(),
                TextInput::make('backdrop_path')
                    ->disabled(),
                Textarea::make('overview')
                    ->disabled()
                    ->columnSpanFull(),
                TextInput::make('vote_average')
                    ->disabled()
                    ->numeric(),
            ]);
    }
}
