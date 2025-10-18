<?php

namespace App\Filament\Resources\EventEquipmentDetails\Tables;

use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class EventEquipmentDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->paginated(false)
            ->columns([
                TextColumn::make('equipment_display')
                    ->label('Peralatan')
                    ->getStateUsing(fn ($record) => optional($record->equipment)?->code . ' - ' . optional($record->equipment)?->name)
                    ->searchable(query: function ($query, $search) {
                        $query->whereHas('equipment', fn ($q) =>
                            $q->where('code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%"));
                    }),
                TextInputColumn::make('quantity')
                    ->label('Jumlah')
                    ->sortable()
                    // kalau quantity = 0, tampilkan & jadikan nilai awal dari eventDetail->quantity
                    ->getStateUsing(
                        fn ($record) =>
                        ($record->quantity ?? 0) > 0
                            ? $record->quantity
                            : ($record->eventDetail?->quantity ?? 0)
                    )
                    // validasi server-side
                    ->rules(['required', 'integer', 'min:0'])
                    // bikin input number + batasan
                    ->extraInputAttributes([
                        'type' => 'number',
                        'min'  => 0,
                        'step' => 1,
                        'inputmode' => 'numeric', // membantu mobile keyboard angka
                    ])
                    // opsional: perapian tampilan
                    ->alignRight()
                    // kalau user kosongkan input, fallback ke eventDetail->quantity
                    ->afterStateUpdated(function ($state, $record) {
                        if ($state === null || $state === '') {
                            $record->update([
                                'quantity' => (int) ($record->eventDetail?->quantity ?? 0),
                            ]);
                        }
                    })
                    ->width('80px')
                    ->disabled(Filament::auth()->user()?->role === 'user'),
                TextInputColumn::make('note')
                    ->label('Catatan')
                    ->rules(['nullable', 'string', 'max:255'])
                    ->placeholder('Ketik lalu enter')
                    ->disabled(Filament::auth()->user()?->role === 'user'),
                ToggleColumn::make('is_checked')
                    ->label('Cek')
                    ->onIcon('heroicon-m-check')
                    ->offIcon('heroicon-m-x-mark')
                    ->alignCenter()
                    ->afterStateUpdated(function (bool $state, $record) {
                        $record->update(['is_checked' => 1]);
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
