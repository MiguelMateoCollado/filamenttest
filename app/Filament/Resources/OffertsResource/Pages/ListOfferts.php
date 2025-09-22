<?php

namespace App\Filament\Resources\OffertsResource\Pages;

use App\Filament\Resources\OffertsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOfferts extends ListRecords
{
    protected static string $resource = OffertsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
