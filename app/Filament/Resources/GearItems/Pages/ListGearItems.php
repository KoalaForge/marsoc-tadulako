<?php

namespace App\Filament\Resources\GearItems\Pages;

use App\Filament\Resources\GearItems\GearItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGearItems extends ListRecords
{
    protected static string $resource = GearItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
