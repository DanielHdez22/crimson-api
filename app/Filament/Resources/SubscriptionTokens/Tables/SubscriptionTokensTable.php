<?php

namespace App\Filament\Resources\SubscriptionTokens\Tables;

use App\Enums\Level;
use App\Enums\RoleName;
use App\Enums\TokenStatus;
use App\Models\SubscriptionToken;
use Endroid\QrCode\Builder\Builder;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class SubscriptionTokensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('token')
                    ->label('Token')
                    ->fontFamily('mono')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('role.name')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (RoleName $state): string => $state->getLabel())
                    ->color(fn (RoleName $state): array => $state->getColor()),
                TextColumn::make('level.name')
                    ->label('Level')
                    ->badge()
                    ->formatStateUsing(fn (Level $state): string => $state->getLabel())
                    ->color(fn (Level $state): array => $state->getColor()),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (TokenStatus $state): string => $state->getLabel())
                    ->color(fn (TokenStatus $state): string => $state->getColor()),
                TextColumn::make('usedBy.name')
                    ->label('Used by')
                    ->placeholder('—'),
                TextColumn::make('expires_at')
                    ->dateTime()
                    ->placeholder('Never')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Generated at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('showQr')
                        ->label('Show QR')
                        ->icon(Heroicon::QrCode)
                        ->modalHeading('Subscription token')
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Close')
                        ->modalContent(fn (SubscriptionToken $record): HtmlString => new HtmlString(
                            '<div class="flex flex-col items-center gap-4 py-4">'
                            . '<img src="' . self::qrDataUri($record->token) . '" alt="QR code" class="rounded-lg" />'
                            . '<p class="font-mono text-lg tracking-widest">' . e($record->token) . '</p>'
                            . '</div>'
                        )),
                    Action::make('revoke')
                        ->label('Revoke')
                        ->icon(Heroicon::NoSymbol)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (SubscriptionToken $record): bool => $record->status === TokenStatus::PENDING)
                        ->action(fn (SubscriptionToken $record) => $record->update(['status' => TokenStatus::REVOKED])),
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

    private static function qrDataUri(string $token): string
    {
        return (new Builder)
            ->build(data: $token, size: 300, margin: 10)
            ->getDataUri();
    }
}
