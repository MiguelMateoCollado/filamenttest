<?php

namespace App\Filament\Resources\CarritoItemResource\Pages;

use App\Filament\Resources\CarritoItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCarritoItem extends EditRecord
{
    protected static string $resource = CarritoItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
