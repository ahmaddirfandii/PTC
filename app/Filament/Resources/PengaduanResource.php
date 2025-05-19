<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengaduanResource\Pages;
use App\Filament\Resources\PengaduanResource\RelationManagers;
use App\Models\Pengaduan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PengaduanResource extends Resource
{
    protected static ?string $model = Pengaduan::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-circle';
    protected static ?string $navigationGroup = 'Manajemen';
    protected static ?string $navigationLabel = 'Pengaduan';
    protected static ?string $pluralLabel = 'Pengaduan';
    protected static ?string $pluralModelLabel = 'Pengaduan';
    protected static ?string $singularLabel = 'Pengaduan';
    protected static ?string $singularModelLabel = 'Pengaduan';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pengaduan')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('deskripsi')
                            ->required()
                            ->columnSpanFull()
                            ->disabled(),
                        Forms\Components\FileUpload::make('lampiran_path')
                            ->label('Lampiran')
                            ->downloadable()
                            ->openable()
                            ->directory('pengaduan-lampiran')
                            ->columnSpanFull()
                            ->disabled(),
                    ]),
                
                Forms\Components\Section::make('Data Pelapor')
                    ->schema([
                        Forms\Components\TextInput::make('nama_pelapor')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\TextInput::make('nik')
                            ->required()
                            ->maxLength(16)
                            ->disabled(),
                        Forms\Components\TextInput::make('kecamatan')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\TextInput::make('kelurahan')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\TextInput::make('no_telepon')
                            ->tel()
                            ->required()
                            ->maxLength(20)
                            ->disabled(),
                    ]),
                
                Forms\Components\Section::make('Penanganan')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'menunggu' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                            ])
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('tanggapan')
                            ->label('Tanggapan')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_pelapor')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'diproses' => 'info',
                        'selesai' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => __(ucfirst($state))),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->label('Status'),
                Tables\Filters\SelectFilter::make('kecamatan')
                    ->options(fn () => \App\Models\User::pluck('domisili_kecamatan', 'domisili_kecamatan')->unique())
                    ->searchable()
                    ->label('Kecamatan'),
                Tables\Filters\SelectFilter::make('kelurahan')
                    ->options(function () {
                        $kecamatan = request()->input('filters.kecamatan');
                        $query = \App\Models\User::query();
                        
                        if ($kecamatan) {
                            $query->where('domisili_kecamatan', $kecamatan);
                        }
                        
                        return $query->pluck('domisili_kelurahan', 'domisili_kelurahan')->unique();
                    })
                    ->searchable()
                    ->label('Kelurahan')
                    ->hidden(fn () => !request()->has('filters.kecamatan')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('tanggapi')
                    ->label('Tanggapi')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->form([
                        Forms\Components\Textarea::make('tanggapan')
                            ->required()
                            ->label('Tanggapan')
                            ->default(fn (Pengaduan $record) => $record->tanggapan),
                        Forms\Components\Select::make('status')
                            ->options([
                                'menunggu' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                            ])
                            ->default(fn (Pengaduan $record) => $record->status)
                            ->required(),
                    ])
                    ->action(function (array $data, Pengaduan $record): void {
                        $record->update([
                            'tanggapan' => $data['tanggapan'],
                            'status' => $data['status'],
                            'ditutup_pada' => $data['status'] === 'selesai' ? now() : null,
                        ]);
                    })
                    ->visible(fn (Pengaduan $record): bool => $record->status !== 'selesai'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPengaduans::route('/'),
            'view' => Pages\ViewPengaduan::route('/{record}'),
        ];
    }
}
