<?php

namespace App\Filament\Resources\EventEquipmentDetails\Pages;

use App\Filament\Resources\EventDetails\EventDetailResource;
use App\Filament\Resources\EventEquipmentDetails\EventEquipmentDetailResource;
use App\Models\EventDetail;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListEventEquipmentDetails extends ListRecords
{
    protected static string $resource = EventEquipmentDetailResource::class;

    public ?int $eventDetailId = null;

    public EventDetail $eventDetail;
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->outlined()
                ->url(
                    EventDetailResource::getUrl(name: 'index', parameters: ['event_id' => $this->eventDetail->event_id])
                ),
        ];
    }
    public function mount(): void
    {
        $eventDetailId = $this->resolveEventDetailId();

        if (! $eventDetailId) {
            abort(404);
        }

        $this->eventDetailId = $eventDetailId;
        $this->eventDetail = EventDetail::with("event")->findOrFail($eventDetailId);

        parent::mount();
    }

    protected function getTableQuery(): Builder
    {
        if (! $this->eventDetailId) {
            abort(404);
        }

        return static::getResource()::getEloquentQuery()
            ->leftJoin('equipment', 'equipment.id', '=', 'event_equipment_details.equipment_id')
            ->orderBy('equipment.name')
            ->select('event_equipment_details.*')
            ->where('event_detail_id', $this->eventDetailId);
    }

    public function getHeading(): string
    {
        return $this->eventDetail->event->name . "-" . $this->eventDetail->serviceType->name . " (" . $this->eventDetail->quantity . " pax)";
    }

    protected function resolveEventDetailId(): ?int
    {
        $eventDetailId = request()->integer('event_detail_id');

        if ($eventDetailId !== null) {
            return $eventDetailId;
        }

        $queryEventId = request()->input('event_detail_id');

        return $queryEventId !== null ? (int) $queryEventId : null;
    }
}
