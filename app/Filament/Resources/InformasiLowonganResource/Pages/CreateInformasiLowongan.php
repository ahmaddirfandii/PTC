<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInformasiLowongan extends CreateRecord
{
    protected static string $resource = InformasiLowonganResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Informasi lowongan berhasil dibuat';
    }
}
