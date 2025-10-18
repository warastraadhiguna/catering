<?php

namespace App\Filament\Resources\EquipmentSets;

use App\Filament\Resources\EquipmentSets\Pages\CreateEquipmentSet;
use App\Filament\Resources\EquipmentSets\Pages\EditEquipmentSet;
use App\Filament\Resources\EquipmentSets\Pages\ListEquipmentSets;
use App\Filament\Resources\EquipmentSets\Schemas\EquipmentSetForm;
use App\Filament\Resources\EquipmentSets\Tables\EquipmentSetsTable;
use App\Models\EquipmentSet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EquipmentSetResource extends Resource
{
    protected static ?string $model = EquipmentSet::class;
    protected static ?int $navigationSort = 4;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::TableCells;
    protected static \UnitEnum|string|null $navigationGroup = 'Master Data';
    public static function form(Schema $schema): Schema
    {
        return EquipmentSetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EquipmentSetsTable::configure($table);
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
            'index' => ListEquipmentSets::route('/'),
            'create' => CreateEquipmentSet::route('/create'),
            'edit' => EditEquipmentSet::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function getModelLabel(): string
    {
        return __('Set Pondokan');
    }
}
