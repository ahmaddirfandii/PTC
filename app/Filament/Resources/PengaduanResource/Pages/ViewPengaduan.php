<?php

namespace App\Filament\Resources\PengaduanResource\Pages;

use App\Filament\Resources\PengaduanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms;

class ViewPengaduan extends ViewRecord
{
    protected static string $resource = PengaduanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('tanggapi')
                ->label('Tanggapi')
                ->modalHeading('Tanggapi Pengaduan')
                ->form($this->getFormSchema())
                ->action(function (array $data): void {
                    $this->record->update([
                        'tanggapan' => $data['tanggapan'],
                        'status' => $data['status'],
                        'ditutup_pada' => $data['status'] === 'selesai' ? now() : null,
                    ]);
                    $this->refreshFormData([
                        'tanggapan',
                        'status',
                        'ditutup_pada',
                    ]);
                })
                ->modalWidth('4xl')
                ->slideOver(),
            Actions\Action::make('kembali')
                ->label('Kembali ke Daftar')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }
    
    protected function getFormSchema(): array 
    {
        return [
            Forms\Components\Select::make('status')
                ->options([
                    'menunggu' => 'Menunggu',
                    'diproses' => 'Diproses',
                    'selesai' => 'Selesai',
                ])
                ->required()
                ->label('Status'),
                
            Forms\Components\Textarea::make('tanggapan')
                ->required()
                ->label('Isi Tanggapan')
                ->columnSpanFull(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil data user terkait
        $pengaduan = $this->getRecord();
        $user = $pengaduan->user;

        // Isi otomatis data user jika ada
        if ($user) {
            $data['nama_pelapor'] = $user->name;
            $data['nik'] = $user->nik;
            $data['kecamatan'] = $user->domisili_kecamatan;
            $data['kelurahan'] = $user->domisili_kelurahan;
            $data['no_telepon'] = $user->no_telepon;
        }

        return $data;
    }
}
