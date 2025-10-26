<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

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
    
    /**
     * Mutate the form data before creating the record
     * This ensures admin_id is set for admin/superadmin users
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set appropriate fields based on user role
        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('super_admin')) {
            // For admin/superadmin users, set admin_id and leave hrd_id null
            $data['admin_id'] = Auth::id();
            $data['hrd_id'] = null;
            $data['keterangan'] = 'Diterima';
            $data['status'] = 'aktif'; // Admin-created lowongan are active by default
        }
        // Note: HRD should not create lowongan through Filament admin panel
        // They should use the regular HRD interface
        
        return $data;
    }
}
