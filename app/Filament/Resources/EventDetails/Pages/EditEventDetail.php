<?php

namespace App\Filament\Resources\EventDetails\Pages;

use App\Filament\Resources\EventDetails\EventDetailResource;
use Filament\Resources\Pages\EditRecord;

class EditEventDetail extends EditRecord
{
    protected static string $resource = EventDetailResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index', ['event_id' => $this->record->event_id]);
    }
}
