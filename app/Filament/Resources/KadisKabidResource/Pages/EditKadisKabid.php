<?php

namespace App\Filament\Resources\KadisKabidResource\Pages;

use App\Filament\Resources\KadisKabidResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditKadisKabid extends EditRecord
{
    protected static string $resource = KadisKabidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->hidden(fn ($record) => $record && $record->role === 'kadis'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Hapus password jika tidak diisi
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        // Update profesi_lain berdasarkan role dan bidang
        if ($data['role'] === 'kadis') {
            $data['profesi_lain'] = 'Kepala Dinas';
            $data['bidang'] = 'SEKRETARIAT'; // Force bidang untuk KADIS
        } else {
            $data['profesi_lain'] = 'Kepala Bidang ' . $this->getBidangName($data['bidang'] ?? '');
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Sync role
        $this->record->syncRoles([$this->data['role']]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    private function getBidangName(string $bidangCode): string
    {
        return match ($bidangCode) {
            'SEKRETARIAT' => 'Sekretariat',
            'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN' => 'Penempatan dan Pelatihan Ketenagakerjaan',
            'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA' => 'Hubungan Industrial dan Jamsosnaker',
            'BIDANG_KOPERASI_DAN_USAHA_MIKRO' => 'Koperasi dan Usaha Mikro',
            'UPTD_BALAI_LATIHAN_KERJA' => 'UPTD Balai Latihan Kerja',
            default => '',
        };
    }
}
