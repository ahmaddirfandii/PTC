<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KadisKabidResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class KadisKabidResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Kelola Kadis & Kabid';
    protected static ?string $modelLabel = 'Kadis/Kabid';
    protected static ?string $pluralModelLabel = 'Kelola Kadis & Kabid';
    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereIn('role', ['kadis', 'kabid']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereIn('role', ['kadis', 'kabid'])->count();
    }

    public static function form(Form $form): Form
    {
        $bidangOptions = [
            'SEKRETARIAT' => 'Sekretariat',
            'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN' => 'Bidang Penempatan dan Pelatihan Ketenagakerjaan',
            'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA' => 'Bidang Hubungan Industrial dan Jamsosnaker',
            'BIDANG_KOPERASI_DAN_USAHA_MIKRO' => 'Bidang Koperasi dan Usaha Mikro',
            'UPTD_BALAI_LATIHAN_KERJA' => 'UPTD Balai Latihan Kerja'
        ];

        return $form
            ->schema([
                Forms\Components\Select::make('role')
                    ->label('Jabatan')
                    ->options([
                        'kadis' => 'Kepala Dinas (KADIS)',
                        'kabid' => 'Kepala Bidang (KABID)',
                    ])
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('bidang', null)),
                
                Forms\Components\Select::make('bidang')
                    ->label('Bidang')
                    ->options($bidangOptions)
                    ->required()
                    ->visible(fn (callable $get) => $get('role') === 'kabid'),
                
                Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                    
                Forms\Components\TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->maxLength(16)
                    ->unique(ignoreRecord: true),
                    
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                    
                Forms\Components\TextInput::make('no_telepon')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->required()
                    ->maxLength(15),
                    
                Forms\Components\TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->rule(\Illuminate\Validation\Rules\Password::default()),
                    
                // Hidden fields with default values
                Forms\Components\Hidden::make('tempat_lahir')
                    ->default('Parepare'),
                Forms\Components\Hidden::make('tanggal_lahir')
                    ->default(now()->subYears(30)->format('Y-m-d')),
                Forms\Components\Hidden::make('domisili_kecamatan')
                    ->default('Bacukiki'),
                Forms\Components\Hidden::make('domisili_kelurahan')
                    ->default('Lompoe'),
                Forms\Components\Hidden::make('alamat')
                    ->default('Kantor Dinas'),
                Forms\Components\Hidden::make('profesi')
                    ->default('Lainnya'),
                Forms\Components\Hidden::make('kategori_kerja')
                    ->default('AKB'),
                Forms\Components\Hidden::make('status_profesi_lain')
                    ->default(true),
                Forms\Components\Hidden::make('profesi_lain')
                    ->default('Jabatan Struktural'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('role')
                    ->label('Jabatan')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kadis' => 'Kepala Dinas',
                        'kabid' => 'Kepala Bidang',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'kadis' => 'danger',
                        'kabid' => 'primary',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('bidang')
                    ->label('Bidang')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'SEKRETARIAT' => 'Sekretariat',
                        'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN' => 'Penempatan & Pelatihan',
                        'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA' => 'Hubungan Industrial',
                        'BIDANG_KOPERASI_DAN_USAHA_MIKRO' => 'Koperasi & UMKM',
                        'UPTD_BALAI_LATIHAN_KERJA' => 'BLK',
                        default => $state,
                    })
                    ->visible(fn ($record) => $record && $record->role === 'kabid'),
                    
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('no_telepon')
                    ->label('No. Telepon'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'kadis' => 'Kepala Dinas',
                        'kabid' => 'Kepala Bidang',
                    ])
                    ->label('Jabatan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function (Model $record) {
                        ActivityLogService::logCustom(
                            'updated',
                            'User',
                            $record->id,
                            [
                                'message' => 'Data ' . ($record->role === 'kadis' ? 'Kepala Dinas' : 'Kepala Bidang') . ' diperbarui',
                                'role' => $record->role,
                                'bidang' => $record->bidang ?? '-',
                                'updated_by' => auth()->user()->name,
                            ]
                        );
                    }),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record): bool => $record && ($record->role !== 'kadis' || User::where('role', 'kadis')->count() > 1))
                    ->after(function (Model $record) {
                        ActivityLogService::logCustom(
                            'deleted',
                            'User',
                            $record->id,
                            [
                                'message' => 'Data ' . ($record->role === 'kadis' ? 'Kepala Dinas' : 'Kepala Bidang') . ' dihapus',
                                'role' => $record->role,
                                'bidang' => $record->bidang ?? '-',
                                'deleted_by' => auth()->user()->name,
                            ]
                        );
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->hidden(), // Nonaktifkan bulk delete untuk sementara
                ]),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKadisKabids::route('/'),
            'create' => Pages\CreateKadisKabid::route('/create'),
            'edit' => Pages\EditKadisKabid::route('/{record}/edit'),
        ];
    }
    
    protected function afterCreate(): void
    {
        $record = $this->record;
        ActivityLogService::logCustom(
            'created',
            'User',
            $record->id,
            [
                'message' => 'Data ' . ($record->role === 'kadis' ? 'Kepala Dinas' : 'Kepala Bidang') . ' ditambahkan',
                'role' => $record->role,
                'bidang' => $record->bidang ?? '-',
                'created_by' => auth()->user()->name,
            ]
        );
    }
}
