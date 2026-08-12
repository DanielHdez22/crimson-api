<?php

namespace App\Filament\Resources\LibraryItems\Tables;

use App\Http\Integrations\Tmdb\Requests\Series\GetSeriesDetailsRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;
use App\Models\LibraryItem;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LibraryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('poster_path')
                    ->label('')
                    ->state(fn (LibraryItem $record): ?string => $record->poster_path
                        ? "https://image.tmdb.org/t/p/w200{$record->poster_path}"
                        : null)
                    ->height(60),
                TextColumn::make('folder_path')
                    ->label('Folder')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->placeholder('— unmatched —'),
                TextColumn::make('tmdb_id')
                    ->label('TMDB ID')
                    ->numeric()
                    ->sortable()
                    ->url(fn (LibraryItem $record): ?string => $record->tmdb_id
                        ? "https://www.themoviedb.org/{$record->media_type}/{$record->tmdb_id}"
                        : null)
                    ->openUrlInNewTab(),
                TextColumn::make('match_confidence')
                    ->label('Confidence')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->suffix('%')
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'gray',
                        $state < 50  => 'danger',
                        $state < 90  => 'warning',
                        default      => 'success',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('match_confidence')
            ->filters([
                Filter::make('unmatched')
                    ->label('Unmatched only')
                    ->query(fn (Builder $query): Builder => $query->where('tmdb_id', 0)),
                Filter::make('low_confidence')
                    ->label('Low confidence (< 50%)')
                    ->query(fn (Builder $query): Builder => $query->where('tmdb_id', '!=', 0)->where('match_confidence', '<', 50)),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('refreshFromTmdb')
                        ->label('Refresh from TMDB')
                        ->icon(Heroicon::ArrowPath)
                        ->requiresConfirmation()
                        ->visible(fn (LibraryItem $record): bool => $record->tmdb_id > 0)
                        ->action(function (LibraryItem $record): void {
                            $detail = (new TmdbConnector)
                                ->send(new GetSeriesDetailsRequest($record->tmdb_id))
                                ->json();

                            $record->update([
                                'title'            => $detail['name'] ?? $record->title,
                                'poster_path'      => $detail['poster_path'] ?? null,
                                'backdrop_path'    => $detail['backdrop_path'] ?? null,
                                'overview'         => $detail['overview'] ?? null,
                                'vote_average'     => isset($detail['vote_average']) ? (float) $detail['vote_average'] : null,
                                'genre_names'      => collect($detail['genres'] ?? [])->pluck('name')->all(),
                                'match_confidence' => 100,
                            ]);

                            Notification::make()
                                ->title('Refreshed from TMDB')
                                ->success()
                                ->send();
                        }),
                    EditAction::make()
                        ->icon(Heroicon::PencilSquare),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
