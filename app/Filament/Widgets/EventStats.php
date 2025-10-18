<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Events\EventResource;
use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Event Aktif', Event::where("is_active", 1)->count())
                ->description("Dari total ". Event::count() ." event")
                ->icon('heroicon-o-calendar')
                ->color('success')
                ->url(EventResource::getUrl('index')),
        ];
    }
}
