<?php

namespace App\Filament\Resources;

use App\Helpers\DateHelper;

use App\Filament\Resources\BeritaResource\Pages\ListBeritas;
use App\Filament\Resources\BeritaResource\Pages\CreateBerita;
use App\Filament\Resources\BeritaResource\Pages\EditBerita;
use App\Models\Berita;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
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

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationGroup = 'Konten';
    protected static ?string $navigationLabel = 'Kelola Berita';
    protected static ?string $pluralLabel = 'Berita';
    protected static ?string $pluralModelLabel = 'Berita';
    protected static ?string $singularLabel = 'Berita';
    protected static ?string $singularModelLabel = 'Berita';

    public static function getPages(): array
    {
        return [
            'index' => ListBeritas::route('/'),
            'create' => CreateBerita::route('/create'),
            'edit' => EditBerita::route('/{record}/edit'),
        ];
    }

    public static function getPage(string $page): string
    {
        return match ($page) {
            'index' => ListBeritas::class,
            'create' => CreateBerita::class,
            'edit' => EditBerita::class,
            default => throw new \RuntimeException("Page [{$page}] does not exist.")
        };
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('judul')
                                    ->label('Judul Berita')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan judul berita'),
                                
                                DatePicker::make('tanggal')
                                    ->label('Tanggal')
                                    ->required()
                                    ->default(now())
                                    ->maxDate(now())
                                    ->displayFormat('d/m/Y'),
                                
                                TextInput::make('penulis')
                                    ->label('Penulis')
                                    ->required()
                                    ->maxLength(255)
                                    ->default(fn () => auth()->user()->name)
                                    ->placeholder('Nama penulis'),
                            ]),
                        
                        FileUpload::make('gambar')
                            ->label('Gambar Berita')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('berita')
                            ->maxSize(2048) // 2MB
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('675')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->preserveFilenames()
                            ->columnSpanFull()
                            ->helperText('Upload gambar dengan rasio 16:9. Ukuran maksimal 2MB. Direkomendasikan ukuran 1200x675 piksel.')
                            ->downloadable()
                            ->openable()
                            ->previewable(true)
                            ->loadingIndicatorPosition('left')
                            ->panelLayout('integrated')
                            ->removeUploadedFileButtonPosition('right')
                            ->uploadButtonPosition('right')
                            ->uploadProgressIndicatorPosition('left'),
                            
                        RichEditor::make('deskripsi')
                            ->label('Deskripsi')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'link',
                                'blockquote',
                                'codeBlock',
                                'h2',
                                'h3',
                            ])
                            ->columnSpanFull()
                            ->maxLength(65535)
                            ->placeholder('Isi konten berita'),
                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ViewColumn::make('gambar')
                    ->label('Gambar')
                    ->view('filament.tables.columns.berita-image')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('penulis')
                    ->label('Penulis')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->formatStateUsing(fn ($state) => DateHelper::indonesianDate($state, false))
                    ->sortable(),
                // Kolom views dihapus sesuai permintaan
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->searchable()
                    ->formatStateUsing(function (string $state): string {
                        // Hapus semua tag HTML kecuali yang diperbolehkan
                        $allowedTags = '<b><i><u><strong><em><br><p><a><img><ul><ol><li>';
                        $clean = strip_tags($state, $allowedTags);
                        
                        // Hapus spasi berlebih
                        $clean = preg_replace('/\s+/', ' ', $clean);
                        
                        // Hapus karakter aneh
                        $clean = preg_replace('/[^\x{0020}-\x{007E}\x{00A0}-\x{00FF}]/u', '', $clean);
                        
                        // Hapus tag kosong
                        $clean = preg_replace('/<([a-z][a-z0-9]*)\s*[^>]*?\/>/i', '', $clean);
                        
                        return $clean;
                    })
                    ->limit(100),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->formatStateUsing(fn ($state) => DateHelper::indonesianDate($state) . ' ' . $state->format('H:i'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->formatStateUsing(fn ($state) => DateHelper::indonesianDate($state) . ' ' . $state->format('H:i'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('penulis')
                    ->label('Penulis')
                    ->options(
                        Berita::select('penulis')
                            ->distinct()
                            ->pluck('penulis', 'penulis')
                    ),
                Filter::make('tanggal')
                    ->form([
                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        try {
                            return $query->when(
                                $data['tanggal'] ?? null,
                                fn (EloquentBuilder $query, $date): EloquentBuilder => $query->whereDate('tanggal', $date),
                            );
                        } catch (\Exception $e) {
                            // Log error jika terjadi masalah
                            \Illuminate\Support\Facades\Log::error('Error in BeritaResource filter: ' . $e->getMessage());
                            return $query;
                        }
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
