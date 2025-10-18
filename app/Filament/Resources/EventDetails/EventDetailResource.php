<?php

namespace App\Filament\Resources\EventDetails;

use App\Filament\Resources\EventDetails\Pages\CreateEventDetail;
use App\Filament\Resources\EventDetails\Pages\EditEventDetail;
use App\Filament\Resources\EventDetails\Pages\ListEventDetails;
use App\Filament\Resources\EventDetails\Schemas\EventDetailForm;
use App\Filament\Resources\EventDetails\Tables\EventDetailsTable;
use App\Models\EventDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventDetailResource extends Resource
{
    protected static ?string $model = EventDetail::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentMagnifyingGlass;

    public static function form(Schema $schema): Schema
    {
        return EventDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEventDetails::route('/'),
            'create' => CreateEventDetail::route('/create'),
            'edit' => EditEventDetail::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
