<?php

namespace App\Filament\Resources\AdminResource\Pages;

use App\Filament\Resources\AdminResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CreateAdmin extends CreateRecord
{
    protected static string $resource = AdminResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set nilai default untuk semua field yang required
        $data['password'] = $data['password'] ?? Hash::make('password');
        $data['status_profesi_lain'] = false;
        $data['kategori_kerja'] = 'BAK';
        $data['profesi'] = 'Lainnya';
        $data['tempat_lahir'] = $data['tempat_lahir'] ?? 'Kota Parepare';
        $data['tanggal_lahir'] = $data['tanggal_lahir'] ?? now()->subYears(25)->format('Y-m-d');
        $data['domisili_kecamatan'] = $data['domisili_kecamatan'] ?? 'Bacukiki';
        $data['domisili_kelurahan'] = $data['domisili_kelurahan'] ?? 'Bacukiki';
        $data['alamat'] = $data['alamat'] ?? 'Kantor Dinas';
        $data['profesi_lain'] = $data['profesi_lain'] ?? 'Admin';
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        // Assign role ke user
        $this->record->assignRole($this->data['role']);
    }
}
