<?php

namespace App\Filament\Resources\SubscriptionTokens\Pages;

use App\Filament\Resources\SubscriptionTokens\SubscriptionTokenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSubscriptionToken extends EditRecord
{
    protected static string $resource = SubscriptionTokenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
