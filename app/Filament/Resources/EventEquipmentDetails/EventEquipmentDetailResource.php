<?php

namespace App\Filament\Resources\EventEquipmentDetails;

use App\Filament\Resources\EventEquipmentDetails\Pages\CreateEventEquipmentDetail;
use App\Filament\Resources\EventEquipmentDetails\Pages\EditEventEquipmentDetail;
use App\Filament\Resources\EventEquipmentDetails\Pages\ListEventEquipmentDetails;
use App\Filament\Resources\EventEquipmentDetails\Schemas\EventEquipmentDetailForm;
use App\Filament\Resources\EventEquipmentDetails\Tables\EventEquipmentDetailsTable;
use App\Models\EventEquipmentDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventEquipmentDetailResource extends Resource
{
    protected static ?string $model = EventEquipmentDetail::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EventEquipmentDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventEquipmentDetailsTable::configure($table);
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
            'index' => ListEventEquipmentDetails::route('/'),
            // 'create' => CreateEventEquipmentDetail::route('/create'),
            // 'edit' => EditEventEquipmentDetail::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
