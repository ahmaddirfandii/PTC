<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\User;
use App\Services\UserStatisticsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Password;
use Filament\Forms\Set;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ForceDeleteBulkAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengguna';
    protected static ?string $pluralLabel = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Pengguna';
    protected static ?string $singularLabel = 'Pengguna';
    protected static ?string $singularModelLabel = 'Pengguna';

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pribadi')
                    ->schema([
                        Forms\Components\TextInput::make('nik')
                            ->label('NIK')
                            ->required()
                            ->maxLength(16)
                            ->unique(ignoreRecord: true)
                            ->numeric()
                            ->mask(function (Set $set) {
                                $set->pattern('0000000000000000');
                            }),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->nullable()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('no_telepon')
                            ->label('No. Telepon')
                            ->required()
                            ->maxLength(15)
                            ->numeric()
                            ->mask(function (Set $set) {
                                $set->pattern('00000000000000');
                            }),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->maxDate(now()->subYears(15))
                            ->minDate(now()->subYears(64)),
                        Forms\Components\TextInput::make('domisili_kecamatan')
                            ->label('Kecamatan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('domisili_kelurahan')
                            ->label('Kelurahan')
                            ->required()
                            ->maxLength(255),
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
                        Forms\Components\Select::make('bidang')
                            ->label('Bidang')
                            ->nullable()
                            ->options([
                                'SEKRETARIAT' => 'Sekretariat',
                                'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN' => 'Bidang Penempatan dan Pelatihan Ketenagakerjaan',
                                'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA' => 'Bidang Hubungan Industrial dan Jaminan Sosial Tenaga Kerja',
                                'BIDANG_KOPERASI_DAN_USAHA_MIKRO' => 'Bidang Koperasi dan Usaha Mikro',
                                'UPTD_BALAI_LATIHAN_KERJA' => 'UPTD Balai Latihan Kerja'
                            ])
                            ->visible(fn (Get $get) => $get('role') === 'admin'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Informasi Profesi')
                    ->schema([
                        Forms\Components\Select::make('kategori_kerja')
                            ->label('Kategori Kerja')
                            ->required()
                            ->options([
                                'AKB' => 'Angkatan Kerja Berusaha',
                                'AKTB' => 'Angkatan Kerja Tidak Berusaha',
                                'UK' => 'Usia Kerja'
                            ])
                            ->default('UK')
                            ->disabled(fn (Get $get) => $get('profesi') === 'IRT'),
                        Forms\Components\Toggle::make('status_profesi_lain')
                            ->label('Status Profesi Lain')
                            ->required()
                            ->disabled(fn (Get $get) => $get('profesi') !== 'Lainnya'),
                        Forms\Components\TextInput::make('profesi_lain')
                            ->label('Profesi Lain')
                            ->nullable()
                            ->maxLength(255)
                            ->disabled(fn (Get $get) => $get('profesi') !== 'Lainnya' || !$get('status_profesi_lain')),
                        Forms\Components\Password::make('password')
                            ->label('Password')
                            ->required()
                            ->confirmed()
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : $state)
                            ->dehydrated(fn ($state) => filled($state)),
                        Forms\Components\Select::make('role')
                            ->label('Role')
                            ->required()
                            ->options([
                                'super_admin' => 'Super Admin',
                                'admin' => 'Admin',
                                'user' => 'User'
                            ])
                            ->default('user'),
                    ])
                    ->columns(2)
            ]);
    }
}
