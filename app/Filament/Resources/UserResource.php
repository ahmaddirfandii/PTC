<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ForceDeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserResource extends Resource
{
    protected static ?string $model = 'App\Models\User';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Kelola Pengguna';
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
                Section::make('Informasi Pribadi')
                    ->description('Data pribadi pengguna')
                    ->schema([
                        TextInput::make('nik')
                            ->label('NIK')
                            ->required()
                            ->maxLength(16)
                            ->unique(ignoreRecord: true)
                            ->numeric()
                            ->placeholder(fn (Get $get) => $get('nik'))
                            ->default(fn (Get $get) => $get('nik')),
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->placeholder(fn (Get $get) => $get('name'))
                            ->default(fn (Get $get) => $get('name')),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->nullable()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder(fn (Get $get) => $get('email'))
                            ->default(fn (Get $get) => $get('email')),
                        TextInput::make('no_telepon')
                            ->label('No. Telepon')
                            ->required()
                            ->maxLength(15)
                            ->numeric()
                            ->placeholder(fn (Get $get) => $get('no_telepon'))
                            ->default(fn (Get $get) => $get('no_telepon')),
                        TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255)
                            ->placeholder(fn (Get $get) => $get('tempat_lahir'))
                            ->default(fn (Get $get) => $get('tempat_lahir')),
                        DatePicker::make('tanggal_lahir')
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
                            ->maxLength(65535)
                            ->placeholder(fn (Get $get) => $get('alamat'))
                            ->default(fn (Get $get) => $get('alamat')),
                        Select::make('profesi')
                            ->label('Profesi')
                            ->required()
                            ->options([
                                'IRT' => 'IRT',
                                'Mahasiswa' => 'Mahasiswa',
                                'Siswa' => 'Siswa',
                                'Lainnya' => 'Lainnya'
                            ]),
                        Select::make('bidang')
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
                
                Section::make('Informasi Profesi')
                    ->schema([
                        Select::make('kategori_kerja')
                            ->label('Kategori Kerja')
                            ->required()
                            ->options([
                                'AKB' => 'Angkatan Kerja Berusaha',
                                'AKTB' => 'Angkatan Kerja Tidak Berusaha',
                                'BAK' => 'Bukan Angkatan Kerja'
                            ])
                            ->default('BAK')
                            ->disabled(fn (Get $get) => $get('profesi') === 'IRT'),
                        Toggle::make('status_profesi_lain')
                            ->label('Status Profesi Lain')
                            ->required()
                            ->disabled(fn (Get $get) => $get('profesi') !== 'Lainnya'),
                        TextInput::make('profesi_lain')
                            ->label('Profesi Lain')
                            ->nullable()
                            ->maxLength(255)
                            ->placeholder(fn (Get $get) => $get('profesi_lain'))
                            ->default(fn (Get $get) => $get('profesi_lain'))
                            ->disabled(fn (Get $get) => $get('profesi') !== 'Lainnya' || !$get('status_profesi_lain')),
                    ])
                    ->columns(2),

                Section::make('Keamanan')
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_telepon')
                    ->label('No. Telepon')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('domisili_kecamatan')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('domisili_kelurahan')
                    ->label('Kelurahan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('profesi')
                    ->label('Profesi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kategori_kerja')
                    ->label('Kategori Kerja')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('status_profesi_lain')
                    ->label('Status Profesi Lain')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                TextColumn::make('profesi_lain')
                    ->label('Profesi Lain')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('profesi')
                    ->label('Profesi')
                    ->options([
                        'IRT' => 'IRT',
                        'Mahasiswa' => 'Mahasiswa',
                        'Siswa' => 'Siswa',
                        'Lainnya' => 'Lainnya'
                    ])
                    ->searchable(),
                SelectFilter::make('kategori_kerja')
                    ->label('Kategori Kerja')
                    ->options([
                        'AKB' => 'Angkatan Kerja Berusaha',
                        'AKTB' => 'Angkatan Kerja Tidak Berusaha',
                        'BAK' => 'Bukan Angkatan Kerja'
                    ])
                    ->searchable(),
                SelectFilter::make('domisili_kecamatan')
                    ->label('Kecamatan')
                    ->options(function() {
                        return DB::table('users')
                            ->select('domisili_kecamatan')
                            ->distinct()
                            ->where('role', 'user')
                            ->pluck('domisili_kecamatan', 'domisili_kecamatan')
                            ->toArray();
                    })
                    ->searchable(),
                SelectFilter::make('domisili_kelurahan')
                    ->label('Kelurahan')
                    ->options(function() {
                        return DB::table('users')
                            ->select('domisili_kelurahan')
                            ->distinct()
                            ->where('role', 'user')
                            ->pluck('domisili_kelurahan', 'domisili_kelurahan')
                            ->toArray();
                    })
                    ->searchable(),
            ])
            ->query(
                \App\Models\User::query()->where('role', 'user')
            )
            ->defaultSort('created_at', 'desc')
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
                ForceDeleteBulkAction::make(),
            ]);
    }
}
