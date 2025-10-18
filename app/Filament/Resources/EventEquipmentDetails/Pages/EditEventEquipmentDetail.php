<?php

namespace App\Filament\Resources\EventEquipmentDetails\Pages;

use App\Filament\Resources\EventEquipmentDetails\EventEquipmentDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventEquipmentDetail extends EditRecord
{
    protected static string $resource = EventEquipmentDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
