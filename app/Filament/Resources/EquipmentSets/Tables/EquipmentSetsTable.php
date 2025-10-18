<?php

namespace App\Filament\Resources\EquipmentSets\Tables;

use App\Models\EquipmentSet;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class EquipmentSetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->query(
                EquipmentSet::query()
                    ->join('service_types', 'service_types.id', '=', 'equipment_sets.service_type_id')
                    ->join('equipment', 'equipment.id', '=', 'equipment_sets.equipment_id')
                    ->select('equipment_sets.*')
                    ->orderBy('service_types.name')
                    ->orderBy('equipment.name')
            )
            ->columns([
                TextColumn::make('serviceType.name')->label('Jenis')->searchable(),
                TextColumn::make('equipment_display')
                    ->label('Peralatan')
                    ->getStateUsing(
                        fn (EquipmentSet $record) => $record->equipment
                        ? "{$record->equipment->code} - {$record->equipment->name}"
                        : '-'
                    )
                    ->searchable(query: function (EloquentBuilder $query, string $search): EloquentBuilder {
                        return $query->whereHas('equipment', function (EloquentBuilder $relation) use ($search) {
                            $relation->where('code', 'like', "%{$search}%")
                                    ->orWhere('name', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('default_quantity')->label('Jumlah Default'),
            ])
            ->filters([
                SelectFilter::make('service_type_id')
                    ->label('Jenis')
                    ->relationship('serviceType', 'name')
                    ->preload()
                    ->placeholder('Semua'),
            ])
            ->persistFiltersInSession()
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
