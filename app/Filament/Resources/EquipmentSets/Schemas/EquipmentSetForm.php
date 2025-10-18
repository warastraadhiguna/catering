<?php

namespace App\Filament\Resources\EquipmentSets\Schemas;

use App\Models\Equipment;
use App\Models\ServiceType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class EquipmentSetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('service_type_id')
                    ->label('Jenis')
                    ->relationship(
                        name: 'serviceType',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (EloquentBuilder $query) => $query->where('is_active', 1)
                    )
                    ->options(fn () => ServiceType::where('is_active', 1)->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('equipment_id')
                    ->label('Perlengkapan')
                    ->relationship(
                        name: 'equipment',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (EloquentBuilder $query) => $query->where('is_active', 1)
                    )
                    ->getOptionLabelFromRecordUsing(fn (Equipment $record) => "{$record->code} - {$record->name}")
                    ->searchable()
                    ->preload()   // opsional, agar opsi dimuat sekali
                    ->required(),
                TextInput::make('default_quantity')
                ->label('Jumlah Default (nilai 0, berarti mengikuti jumlah pax)')
                ->numeric()
                ->default(0)
                ->minValue(0)
                ->required(),
            ]);
    }
}
