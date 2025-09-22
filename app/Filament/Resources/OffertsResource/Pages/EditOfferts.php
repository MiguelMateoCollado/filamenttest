<?php

namespace App\Filament\Resources\OffertsResource\Pages;

use App\Filament\Resources\OffertsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOfferts extends EditRecord
{
    protected static string $resource = OffertsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
