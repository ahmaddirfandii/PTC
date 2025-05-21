<?php

namespace App\Filament\Resources\KadisKabidResource\Pages;

use App\Filament\Resources\KadisKabidResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKadisKabids extends ListRecords
{
    protected static string $resource = KadisKabidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
