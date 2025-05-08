<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use Filament\Resources\Pages\EditRecord;

class EditInformasiLowongan extends EditRecord
{
    protected static string $resource = InformasiLowonganResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getSavedNotificationTitle(): ?string
    {
        return 'Informasi lowongan berhasil diperbarui';
    }
}
