<?php

namespace App\Filament\Resources\EventDetails\Schemas;

use App\Models\EventDetail;
use App\Models\ServiceType;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('event_id'),
                Select::make('service_type_id')
                    ->label('Jenis')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive() // supaya options re-evaluate saat event_id berubah
                    ->options(function ($get): array {
                        $eventId = $get('event_id');                 // ambil event_id dari Hidden
                        $current = $get('service_type_id');          // nilai terpilih saat ini (kalau edit/create w/ default)

                        // Ambil service_type_id yang sudah dipakai di event tersebut (kecuali yang sedang terpilih)
                        $usedIds = EventDetail::query()
                            ->where('event_id', $eventId)
                            ->when($current, fn ($q) => $q->where('service_type_id', '!=', $current))
                            ->distinct()
                            ->pluck('service_type_id')
                            ->toArray();

                        // Tampilkan hanya service type aktif yang belum dipakai
                        return ServiceType::query()
                            ->where('is_active', 1)
                            ->when(!empty($usedIds), fn ($q) => $q->whereNotIn('id', $usedIds))
                            // jika ingin tetap menampilkan current pada saat edit (meski disabled, ini aman):
                            ->when($current, fn ($q) => $q->orWhere('id', $current))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    // Kalau ingin tidak bisa diubah saat edit:
                    ->disabled(fn (string $operation) => $operation === 'edit')
                    // (opsional) saat edit, jangan kirim ulang nilai ke server
                    ->dehydrated(fn (string $operation) => $operation !== 'edit'),
                TextInput::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                Textarea::make('note')
                    ->label('Catatan')
                    ->rows(3),
            ]);
    }
}
