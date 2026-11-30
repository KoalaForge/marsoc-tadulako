<?php

namespace App\Filament\Resources\GearItems\Pages;

use App\Filament\Resources\GearItems\GearItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGearItem extends EditRecord
{
    protected static string $resource = GearItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
