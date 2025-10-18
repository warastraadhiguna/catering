<?php

namespace App\Filament\Resources\EventDetails\Pages;

use App\Filament\Resources\EventDetails\EventDetailResource;
use App\Models\Event;
use Filament\Resources\Pages\CreateRecord;

class CreateEventDetail extends CreateRecord
{
    protected static string $resource = EventDetailResource::class;

    protected ?Event $event = null;
    public ?int $eventId = null;

    public function mount(): void
    {
        $eventId = $this->resolveEventId();

        if (! $eventId) {
            abort(404);
        }

        $this->eventId = $eventId;
        $this->event = Event::findOrFail($eventId);

        parent::mount();

        $this->form->fill([
            'event_id' => $this->eventId,
        ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $eventId = $this->eventId ?? $this->event?->id ?? $this->resolveEventId();

        if (! $eventId) {
            abort(404);
        }

        $this->event ??= Event::findOrFail($eventId);
        $this->eventId = $eventId;

        $data['event_id'] = $this->eventId;

        return $data;
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('Create')
                ->color('primary'),
            $this->getCancelFormAction()
                ->label('Batal')
                ->color('gray')
                ->url(fn () => ($eventId = $this->eventId ?? $this->resolveEventId())
                    ? $this->getResource()::getUrl('index', ['event_id' => $eventId])
                    : $this->getResource()::getUrl('index')),
        ];
    }

    protected function getRedirectUrl(): string
    {
        $eventId = $this->eventId ?? $this->event?->id ?? $this->resolveEventId();

        return $eventId
            ? $this->getResource()::getUrl('index', ['event_id' => $eventId])
            : $this->getResource()::getUrl('index');
    }

    protected function resolveEventId(): ?int
    {
        $eventId = request()->integer('event_id');

        if ($eventId !== null) {
            return $eventId;
        }

        $queryEventId = request()->input('query.event_id');

        return $queryEventId !== null ? (int) $queryEventId : null;
    }
}
