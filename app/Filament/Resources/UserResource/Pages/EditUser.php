<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Set;

class EditUser extends EditRecord
{
    protected static string $resource = 'App\Filament\Resources\UserResource';

    public static function route(string $path): \Filament\Resources\Pages\PageRegistration
    {
        return parent::route($path);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getSavedNotificationTitle(): ?string
    {
        return 'Data user berhasil disimpan';
    }
    
    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Informasi Pribadi')
                ->description('Data pribadi pengguna')
                ->schema([
                    Forms\Components\TextInput::make('nik')
                        ->label('NIK')
                        ->required()
                        ->maxLength(16)
                        ->numeric(),
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('no_telepon')
                        ->label('No. Telepon')
                        ->required()
                        ->maxLength(15)
                        ->numeric(),
                    Forms\Components\TextInput::make('tempat_lahir')
                        ->label('Tempat Lahir')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\DatePicker::make('tanggal_lahir')
                        ->label('Tanggal Lahir')
                        ->required()
                        ->maxDate(now()->subYears(15))
                        ->minDate(now()->subYears(64)),
                    Forms\Components\Select::make('domisili_kecamatan')
                        ->label('Kecamatan')
                        ->required()
                        ->live()
                        ->options([
                            'Bacukiki' => 'Bacukiki',
                            'Bacukiki Barat' => 'Bacukiki Barat',
                            'Soreang' => 'Soreang',
                            'Ujung' => 'Ujung'
                        ])
                        ->afterStateUpdated(function (Set $set, $state) {
                            $set('domisili_kelurahan', null);
                        }),
                    Forms\Components\Select::make('domisili_kelurahan')
                        ->label('Kelurahan')
                        ->required()
                        ->live()
                        ->options(function (Get $get) {
                            $kecamatan = $get('domisili_kecamatan');
                            
                            if (!$kecamatan) {
                                return [];
                            }
                            
                            $kelurahanOptions = [
                                'Bacukiki' => [
                                    'Galung Maloang' => 'Galung Maloang',
                                    'Lemoe' => 'Lemoe',
                                    'Lompoe' => 'Lompoe',
                                    'Watang Bacukiki' => 'Watang Bacukiki'
                                ],
                                'Bacukiki Barat' => [
                                    'Bumi Harapan' => 'Bumi Harapan',
                                    'Cappa Galung' => 'Cappa Galung',
                                    'Kampung Baru' => 'Kampung Baru',
                                    'Lumpue' => 'Lumpue',
                                    'Sumpang Minangae' => 'Sumpang Minangae',
                                    'Tiro Sompe' => 'Tiro Sompe'
                                ],
                                'Soreang' => [
                                    'Bukit Harapan' => 'Bukit Harapan',
                                    'Bukit Indah' => 'Bukit Indah',
                                    'Kampung Pisang' => 'Kampung Pisang',
                                    'Lakessi' => 'Lakessi',
                                    'Ujung Baru' => 'Ujung Baru',
                                    'Ujung Lare' => 'Ujung Lare',
                                    'Watang Soreang' => 'Watang Soreang'
                                ],
                                'Ujung' => [
                                    'Labukkang' => 'Labukkang',
                                    'Lapadde' => 'Lapadde',
                                    'Mallusetasi' => 'Mallusetasi',
                                    'Ujung Bulu' => 'Ujung Bulu',
                                    'Ujung Sabbang' => 'Ujung Sabbang'
                                ]
                            ];
                            
                            return $kelurahanOptions[$kecamatan] ?? [];
                        })
                        ->disabled(function (Get $get) {
                            return !$get('domisili_kecamatan');
                        }),
                    Forms\Components\Textarea::make('alamat')
                        ->label('Alamat Lengkap')
                        ->required()
                        ->maxLength(65535),
                    Forms\Components\Select::make('profesi')
                        ->label('Profesi')
                        ->required()
                        ->options([
                            'IRT' => 'IRT',
                            'Mahasiswa' => 'Mahasiswa',
                            'Siswa' => 'Siswa',
                            'Lainnya' => 'Lainnya'
                        ]),
                    Forms\Components\Select::make('role')
                        ->label('Role')
                        ->required()
                        ->options([
                            'super_admin' => 'Super Admin',
                            'admin' => 'Admin',
                            'user' => 'User'
                        ])
                        ->visible(fn (Get $get) => $get('role') === 'admin'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Keamanan')
                ->description('Pengaturan akses dan keamanan')
                ->schema([
                    Forms\Components\Section::make('Password')
                        ->schema([
                            Forms\Components\TextInput::make('password')
                                ->label('Password')
                                ->password()
                                ->required()
                                ->minLength(8)
                                ->maxLength(255)
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : $state)
                                ->dehydrated(fn ($state) => filled($state))
                                ->rules(['confirmed']),
                            Forms\Components\TextInput::make('password_confirmation')
                                ->label('Konfirmasi Password')
                                ->password()
                                ->required()
                                ->minLength(8)
                                ->maxLength(255)
                                ->dehydrated(false)
                        ])
                        ->columns(2),
                ])
                ->columns(2),
        ];
    }
}