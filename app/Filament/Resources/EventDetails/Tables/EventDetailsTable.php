<?php

namespace App\Filament\Resources\EventDetails\Tables;

use App\Filament\Resources\EventDetails\EventDetailResource;
use App\Filament\Resources\EventEquipmentDetails\EventEquipmentDetailResource;
use App\Models\EventDetail;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EventDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->paginated(false)
            ->query(
                EventDetail::query()
                    ->leftJoin('service_types', 'service_types.id', '=', 'event_details.service_type_id')
                    ->select('event_details.*')
                    ->orderBy('service_types.name')
            )
            ->columns([
                TextColumn::make('serviceType.name')
                    ->label('Jenis')
                    ->searchable(),
                TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('detail_equipment')
                    ->label('Peralatan')
                    ->icon('heroicon-o-queue-list')
                    ->color('info')
                    ->url(fn ($record) => EventEquipmentDetailResource::getUrl(
                        'index',
                        ['event_detail_id' => $record->id]
                    )),
                EditAction::make()
                    ->url(fn ($record) => EventDetailResource::getUrl('edit', [
                        'record' => $record,
                        'event_id' => $record->event_id,
                    ]))->visible(Auth::user()->role === 'admin'),
                DeleteAction::make()->visible(Auth::user()->role === 'admin'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])->visible(Auth::user()->role === 'admin'),
            ]);
    }
}
