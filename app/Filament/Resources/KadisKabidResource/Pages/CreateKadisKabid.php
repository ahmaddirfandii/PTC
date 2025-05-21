<?php

namespace App\Filament\Resources\KadisKabidResource\Pages;

use App\Filament\Resources\KadisKabidResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateKadisKabid extends CreateRecord
{
    protected static string $resource = KadisKabidResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Generate email if not provided
        if (empty($data['email'])) {
            $username = Str::slug($data['name']);
            $data['email'] = "{$username}@disnaker.parepare.go.id";
            
            // Make sure email is unique
            $counter = 1;
            while (User::where('email', $data['email'])->exists()) {
                $data['email'] = "{$username}{$counter}@disnaker.parepare.go.id";
                $counter++;
            }
        }
        
        // Set default password if not provided
        if (empty($data['password'])) {
            $data['password'] = Hash::make('password');
        }
        
        // Set default NIK if not provided for KADIS
        if (empty($data['nik']) && $data['role'] === 'kadis') {
            $data['nik'] = '737112010170001';
        }
        
        // Set default NIK if not provided for KABID
        if (empty($data['nik']) && $data['role'] === 'kabid') {
            $lastKabid = User::where('role', 'kabid')->orderBy('id', 'desc')->first();
            $lastNik = $lastKabid ? (int)substr($lastKabid->nik, -3) : 0;
            $newNik = '73711201018' . str_pad($lastNik + 1, 3, '0', STR_PAD_LEFT);
            $data['nik'] = $newNik;
        }
        
        // Set profesi_lain based on role
        if ($data['role'] === 'kadis') {
            $data['profesi_lain'] = 'Kepala Dinas';
        } else {
            $data['profesi_lain'] = 'Kepala Bidang ' . $this->getBidangName($data['bidang'] ?? '');
        }
        
        return $data;
    }
    
    protected function afterCreate(): void
    {
        // Assign role to the user
        $this->record->assignRole($this->data['role']);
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
