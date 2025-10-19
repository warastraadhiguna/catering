<?php

namespace App\Filament\Resources\EventDetails\Pages;

use App\Filament\Resources\EventDetails\EventDetailResource;
use App\Filament\Resources\Events\EventResource;
use App\Models\Event;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListEventDetails extends ListRecords
{
    protected static string $resource = EventDetailResource::class;
    public ?int $eventId = null;
    public ?string $eventName = null;

    public function mount(): void
    {
        $eventId = $this->resolveEventId();

        if (! $eventId) {
            abort(404);
        }

        $this->eventId = $eventId;
        $event = Event::findOrFail($eventId);
        $this->eventName = $event->name;

        parent::mount();
    }

    protected function getTableQuery(): Builder
    {
        if (! $this->eventId) {
            abort(404);
        }

        return static::getResource()::getEloquentQuery()
            ->leftJoin('service_types', 'service_types.id', '=', 'event_details.service_type_id')
            ->orderBy('service_types.name')
            ->select('event_details.*')
            ->where('event_id', $this->eventId);
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->url(fn (): string => static::getResource()::getUrl('create', [
                    'event_id' => $this->eventId,
                ]))->visible(Auth::user()->role === 'admin'),
            Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->outlined()
                ->url(
                    EventResource::getUrl('index')
                ),
        ];
    }

    public function getHeading(): string
    {
        return 'Detail Event: ' . ($this->eventName ?? 'Tanpa Nama');
    }

    protected function resolveEventId(): ?int
    {
        $eventId = request()->integer('event_id');

        if ($eventId !== null) {
            return $eventId;
        }

        $queryEventId = request()->input('event_id');

        return $queryEventId !== null ? (int) $queryEventId : null;
    }

}
