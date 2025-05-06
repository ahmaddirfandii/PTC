<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInformasiLowongans extends ListRecords
{
    protected static string $resource = InformasiLowonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
