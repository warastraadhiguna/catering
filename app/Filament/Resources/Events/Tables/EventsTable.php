<?php

namespace App\Filament\Resources\Events\Tables;

use App\Filament\Resources\EventDetails\EventDetailResource;
use Filament\Actions\Action as ActionsAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Facades\Auth;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->modifyQueryUsing(
                fn (EloquentBuilder $query) => $query
                    ->orderByDesc('event_date')
                    ->orderByDesc('is_active')
            )
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('event_date')
                    ->label('Tanggal Event')
                    ->dateTime('d M Y H:i'),
                TextColumn::make('note')->label('Catatan'),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => (int) $state === 1 ? 'Aktif' : 'Non Aktif')
                    ->badge()
                    ->color(fn ($state) => (int) $state === 1 ? 'success' : 'gray'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionsAction::make('details')
                    ->label('Detail Event')
                    ->icon('heroicon-o-queue-list')
                    ->color('info')
                    ->url(fn ($record) => EventDetailResource::getUrl(
                        'index',
                        ['event_id' => $record->id]
                    )),
                EditAction::make()->visible(Auth::user()->role === 'admin'),
                DeleteAction::make()->visible(Auth::user()->role === 'admin'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])->visible(Auth::user()->role === 'admin'),
            ]);
    }
}
