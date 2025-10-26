<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InformasiLowonganResource\Pages\ListInformasiLowongans;
use App\Filament\Resources\InformasiLowonganResource\Pages\CreateInformasiLowongan;
use App\Filament\Resources\InformasiLowonganResource\Pages\EditInformasiLowongan;
use App\Models\InformasiLowongan;
use Illuminate\Support\Collection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ForceDeleteBulkAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

class InformasiLowonganResource extends Resource
{
    protected static ?string $model = InformasiLowongan::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Konten';
    protected static ?string $navigationLabel = 'Kelola Informasi Lowongan';
    protected static ?string $pluralLabel = 'Informasi Lowongan';
    protected static ?string $pluralModelLabel = 'Informasi Lowongan';
    protected static ?string $singularLabel = 'Informasi Lowongan';
    protected static ?string $singularModelLabel = 'Informasi Lowongan';

    public static function getPages(): array
    {
        return [
            'index' => ListInformasiLowongans::route('/'),
            'create' => CreateInformasiLowongan::route('/create'),
            'edit' => EditInformasiLowongan::route('/{record}/edit'),
        ];
    }

    public static function getPage(string $page): string
    {
        return match ($page) {
            'index' => ListInformasiLowongans::class,
            'create' => CreateInformasiLowongan::class,
            'edit' => EditInformasiLowongan::class,
            default => throw new \RuntimeException("Page [{$page}] does not exist.")
        };
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Dasar Lowongan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('judul')
                                    ->label('Judul Lowongan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan judul lowongan')
                                    ->helperText('Judul singkat dan jelas tentang posisi yang ditawarkan'),
                                
                                TextInput::make('perusahaan')
                                    ->label('Perusahaan / Instansi')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Nama perusahaan atau instansi')
                                    ->helperText('Nama perusahaan atau instansi yang membuka lowongan'),
                                
                                TextInput::make('posisi')
                                    ->label('Posisi / Jabatan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Admin, Programmer, Marketing')
                                    ->helperText('Jabatan yang ditawarkan dalam lowongan'),
                                
                                TextInput::make('lokasi')
                                    ->label('Lokasi Penempatan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Kota/kabupaten tempat bekerja')
                                    ->helperText('Lokasi tempat kerja/penempatan'),
                                
                                Select::make('jenis_lowongan')
                                    ->label('Wilayah Penempatan')
                                    ->required()
                                    ->options([
                                        'dalam_negeri' => 'Dalam Negeri',
                                        'luar_negeri' => 'Luar Negeri',
                                    ])
                                    ->default('dalam_negeri')
                                    ->helperText('Apakah lowongan untuk dalam atau luar negeri'),
                                
                                Select::make('jenis_pekerjaan')
                                    ->label('Jenis Pekerjaan')
                                    ->required()
                                    ->options([
                                        'penuh_waktu' => 'Penuh Waktu (Full Time)',
                                        'paruh_waktu' => 'Paruh Waktu (Part Time)',
                                        'magang' => 'Magang (Internship)',
                                        'kontrak' => 'Kontrak',
                                        'freelance' => 'Freelance',
                                    ])
                                    ->default('penuh_waktu')
                                    ->helperText('Jenis kontrak pekerjaan yang ditawarkan'),
                                
                                TextInput::make('gaji')
                                    ->label('Gaji (Opsional)')
                                    ->prefix('Rp')
                                    ->numeric()
                                    ->minValue(0) // Prevent negative values
                                    ->step(1000000) // Increment/decrement by 1 million
                                    ->placeholder('Masukkan nominal, contoh: 5000000')
                                    ->helperText('Masukkan hanya angka. Gunakan tombol atas/bawah untuk menambah/mengurangi Rp1.000.000')
                                    ->afterStateHydrated(function ($state, callable $set) {
                                        // Remove formatting when editing existing value
                                        if ($state) {
                                            // Remove Rp, spaces, periods, and commas
                                            $numericValue = preg_replace('/[Rp\s\.\,]/', '', $state);
                                            $set('gaji', $numericValue);
                                        }
                                    })
                                    ->dehydrateStateUsing(function ($state) {
                                        if (!$state) return null;
                                        
                                        // Convert to numeric value
                                        $numericValue = preg_replace('/[^0-9]/', '', $state);
                                        
                                        // Format as Indonesian Rupiah
                                        return 'Rp' . number_format((int)$numericValue, 0, ',', '.');
                                    }),
                                
                                Select::make('status')
                                    ->label('Status Lowongan')
                                    ->required()
                                    ->options([
                                        'aktif' => 'Aktif',
                                        'ditutup' => 'Ditutup',
                                    ])
                                    ->default('aktif')
                                    ->helperText('Status lowongan untuk keperluan filtering'),
                                
                                Select::make('keterangan')
                                    ->label('Keterangan')
                                    ->options([
                                        'Diterima' => 'Diterima',
                                        'Ditolak' => 'Ditolak',
                                    ])
                                    ->default(function ($record) {
                                        // Check if this is a new record or an existing one
                                        if (!$record) {
                                            // For new records, set default based on user role
                                            return auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin') ? 'Diterima' : 'Ditolak';
                                        }
                                        
                                        // For existing records, keep the current value
                                        return $record->keterangan;
                                    })
                                    ->helperText('Keterangan status persetujuan lowongan'),
                            ]),
                    ])
                    ->collapsible(),

                Section::make('Detail & Persyaratan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DatePicker::make('tanggal')
                                    ->label('Tanggal Posting')
                                    ->required()
                                    ->default(now())
                                    ->maxDate(now())
                                    ->displayFormat('d/m/Y')
                                    ->helperText('Tanggal lowongan diposting'),
                                
                                DatePicker::make('batas_pendaftaran')
                                    ->label('Batas Akhir Pendaftaran')
                                    ->required()
                                    ->minDate(now())
                                    ->displayFormat('d/m/Y')
                                    ->helperText('Tanggal terakhir pengiriman lamaran'),
                                
                                TextInput::make('link_pendaftaran')
                                    ->label('Link Pendaftaran')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Email, URL Google Form, atau link portal rekrutmen')
                                    ->helperText('URL atau email untuk mengirim lamaran'),
                                
                                TextInput::make('kontak')
                                    ->label('Nomor Kontak / Narahubung (Opsional)')
                                    ->maxLength(255)
                                    ->placeholder('Nomor telepon atau kontak narahubung')
                                    ->helperText('Untuk pertanyaan lebih lanjut dari pelamar'),
                            ]),
                        
                        RichEditor::make('deskripsi')
                            ->label('Deskripsi Pekerjaan')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull()
                            ->placeholder('Uraian detail tentang pekerjaan dan tanggung jawab'),
                        
                        RichEditor::make('kualifikasi')
                            ->label('Kualifikasi / Persyaratan')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull()
                            ->placeholder('Pendidikan, keahlian, dan pengalaman yang dibutuhkan'),
                    ])
                    ->collapsible(),

                Section::make('Materi Promosi')
                    ->schema([
                        Forms\Components\FileUpload::make('poster')
                            ->label('Unggah Poster / Flyer Lowongan (Opsional)')
                            ->image()
                            ->maxSize(2048)
                            ->directory('lowongan-posters')
                            ->visibility('public')
                            ->imagePreviewHeight('250')
                            ->columnSpanFull()
                            ->helperText('Format: JPG, PNG, atau PDF. Ukuran maksimal: 2MB'),
                    ])
                    ->collapsible(),
            ])
            ->statePath('data');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul Lowongan')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->description(fn (InformasiLowongan $record): string => $record->posisi),
                
                TextColumn::make('perusahaan')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('creator')
                    ->label('Dibuat Oleh')
                    ->getStateUsing(function (InformasiLowongan $record): ?string {
                        if ($record->hrd_id) {
                            return $record->hrd->nama_perusahaan ?? 'HRD';
                        } elseif ($record->admin_id) {
                            return $record->admin->name ?? 'Admin';
                        }
                        return null;
                    })
                    ->description(fn (InformasiLowongan $record): ?string => $record->hrd_id ? 'HRD' : ($record->admin_id ? 'Admin' : null))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),
                
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => fn ($state): bool => $state === 'aktif',
                        'danger' => fn ($state): bool => $state === 'ditutup',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                    
                BadgeColumn::make('keterangan')
                    ->label('Keterangan')
                    ->colors([
                        'success' => fn ($state): bool => $state === 'Diterima',
                        'danger' => fn ($state): bool => $state === 'Ditolak',
                    ])
                    ->sortable(),
                
                BadgeColumn::make('jenis_pekerjaan')
                    ->label('Jenis Pekerjaan')
                    ->colors([
                        'primary' => fn ($state): bool => $state === 'penuh_waktu',
                        'warning' => fn ($state): bool => $state === 'paruh_waktu',
                        'success' => fn ($state): bool => $state === 'magang',
                        'danger' => fn ($state): bool => $state === 'kontrak',
                        'info' => fn ($state): bool => $state === 'freelance',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'penuh_waktu' => 'Penuh Waktu',
                        'paruh_waktu' => 'Paruh Waktu',
                        'magang' => 'Magang',
                        'kontrak' => 'Kontrak',
                        'freelance' => 'Freelance',
                        default => ucfirst($state),
                    })
                    ->sortable(),
                
                BadgeColumn::make('jenis_lowongan')
                    ->label('Wilayah')
                    ->colors([
                        'success' => fn ($state): bool => $state === 'dalam_negeri',
                        'primary' => fn ($state): bool => $state === 'luar_negeri',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                        default => $state,
                    })
                    ->sortable(),
                
                TextColumn::make('tanggal')
                    ->label('Tgl. Posting')
                    ->date('d M Y')
                    ->sortable(),
                
                TextColumn::make('batas_pendaftaran')
                    ->label('Deadline')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn (InformasiLowongan $record): string => $record->batas_pendaftaran < now() ? 'danger' : 'primary'),
                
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
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'ditutup' => 'Ditutup',
                    ]),
                
                SelectFilter::make('jenis_lowongan')
                    ->label('Wilayah Penempatan')
                    ->options([
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                    ]),
                
                SelectFilter::make('jenis_pekerjaan')
                    ->label('Jenis Pekerjaan')
                    ->options([
                        'penuh_waktu' => 'Penuh Waktu',
                        'paruh_waktu' => 'Paruh Waktu',
                        'magang' => 'Magang',
                        'kontrak' => 'Kontrak',
                        'freelance' => 'Freelance',
                    ]),
                
                Filter::make('perusahaan')
                    ->form([
                        TextInput::make('perusahaan')
                            ->label('Perusahaan')
                            ->placeholder('Cari berdasarkan nama perusahaan')
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        return $query->when(
                            $data['perusahaan'] ?? null,
                            fn (EloquentBuilder $query, $perusahaan): EloquentBuilder => $query->where('perusahaan', 'like', "%{$perusahaan}%"),
                        );
                    }),
                
                Filter::make('lokasi')
                    ->form([
                        TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->placeholder('Cari berdasarkan lokasi')
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        return $query->when(
                            $data['lokasi'] ?? null,
                            fn (EloquentBuilder $query, $lokasi): EloquentBuilder => $query->where('lokasi', 'like', "%{$lokasi}%"),
                        );
                    }),
                
                // Filter tanggal yang disederhanakan
                Filter::make('tanggal_posting')
                    ->label('Filter Tanggal Posting')
                    ->form([
                        DatePicker::make('tanggal_posting')
                            ->label('Tanggal Posting')
                            ->placeholder('Pilih tanggal posting')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        return $query->when(
                            $data['tanggal_posting'] ?? null,
                            fn (EloquentBuilder $query, $date): EloquentBuilder => $query->whereDate('tanggal', '=', $date),
                        );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        
                        if ($data['tanggal_posting'] ?? null) {
                            $indicators['tanggal_posting'] = 'Tanggal posting: ' . date('d/m/Y', strtotime($data['tanggal_posting']));
                        }
                        
                        return $indicators;
                    }),
                
                Filter::make('batas_pendaftaran')
                    ->label('Filter Deadline')
                    ->form([
                        DatePicker::make('deadline_pelamaran')
                            ->label('Deadline Pelamaran')
                            ->placeholder('Pilih tanggal deadline')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        return $query->when(
                            $data['deadline_pelamaran'] ?? null,
                            fn (EloquentBuilder $query, $date): EloquentBuilder => $query->whereDate('batas_pendaftaran', '=', $date),
                        );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        
                        if ($data['deadline_pelamaran'] ?? null) {
                            $indicators['deadline_pelamaran'] = 'Deadline pelamaran: ' . date('d/m/Y', strtotime($data['deadline_pelamaran']));
                        }
                        
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Detail Informasi Lowongan')
                    ->modalContent(fn (InformasiLowongan $record) => view(
                        'filament.resources.informasi-lowongan.view',
                        ['record' => $record]
                    )),
                EditAction::make(),
                DeleteAction::make(),
                
                // Quick approval action for HRD submissions
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (InformasiLowongan $record): bool => 
                        // Only show for HRD submissions that are not already approved
                        !empty($record->hrd_id) && $record->keterangan !== 'Diterima')
                    ->modalHeading('Setujui Lowongan')
                    ->modalDescription('Lowongan akan disetujui dan akan terlihat oleh publik jika statusnya aktif.')
                    ->modalSubmitActionLabel('Setujui')
                    ->modalIcon('heroicon-o-check-circle')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Status Lowongan')
                            ->options([
                                'aktif' => 'Aktif',
                                'ditutup' => 'Ditutup',
                            ])
                            ->default('aktif')
                            ->required()
                            ->helperText('Lowongan akan terlihat oleh publik jika statusnya aktif'),
                    ])
                    ->action(function (InformasiLowongan $record, array $data): void {
                        $record->update([
                            'keterangan' => 'Diterima',
                            'status' => $data['status'],
                        ]);
                        
                        Notification::make()
                            ->title('Lowongan berhasil disetujui')
                            ->success()
                            ->send();
                    }),
                    
                // Quick rejection action for HRD submissions
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (InformasiLowongan $record): bool => 
                        // Only show for HRD submissions that are not already rejected
                        !empty($record->hrd_id) && $record->keterangan !== 'Ditolak')
                    ->modalHeading('Tolak Lowongan')
                    ->modalDescription('Lowongan akan ditolak dan tidak akan terlihat oleh publik.')
                    ->modalSubmitActionLabel('Tolak')
                    ->modalIcon('heroicon-o-x-circle')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Penolakan')
                            ->placeholder('Berikan alasan mengapa lowongan ini ditolak')
                            ->helperText('Alasan ini akan ditampilkan kepada user yang membuat lowongan')
                            ->required(),
                    ])
                    ->action(function (InformasiLowongan $record, array $data): void {
                        $record->update([
                            'keterangan' => 'Ditolak',
                            'status' => 'ditutup', // Automatically set status to closed when rejected
                            'rejection_reason' => $data['rejection_reason'], // Store the rejection reason
                        ]);
                        
                        Notification::make()
                            ->title('Lowongan berhasil ditolak')
                            ->success()
                            ->send();
                    }),
                    
                // Set to processing action
                Tables\Actions\Action::make('process')
                    ->label('Proses')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->visible(fn (InformasiLowongan $record): bool => 
                        // Only show for HRD submissions that are not in processing
                        !empty($record->hrd_id) && $record->keterangan !== 'Diproses')
                    ->action(function (InformasiLowongan $record): void {
                        $record->update([
                            'keterangan' => 'Diproses',
                        ]);
                        
                        Notification::make()
                            ->title('Lowongan diubah ke status Diproses')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('ubah_status_aktif')
                        ->label('Ubah Status → Aktif')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                $record->update(['status' => 'aktif']);
                            }
                        }),
                    Tables\Actions\BulkAction::make('ubah_status_ditutup')
                        ->label('Ubah Status → Ditutup')
                        ->color('danger')
                        ->icon('heroicon-o-x-circle')
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                $record->update(['status' => 'ditutup']);
                            }
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
