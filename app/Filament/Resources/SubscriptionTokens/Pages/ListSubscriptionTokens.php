<?php

namespace App\Filament\Resources\SubscriptionTokens\Pages;

use App\Filament\Resources\SubscriptionTokens\SubscriptionTokenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListSubscriptionTokens extends ListRecords
{
    protected static string $resource = SubscriptionTokenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon(Heroicon::Ticket),
        ];
    }
}
