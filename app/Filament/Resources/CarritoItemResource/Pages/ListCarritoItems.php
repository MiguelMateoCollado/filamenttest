<?php

namespace App\Filament\Resources\CarritoItemResource\Pages;

use App\Filament\Resources\CarritoItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCarritoItems extends ListRecords
{
    protected static string $resource = CarritoItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
