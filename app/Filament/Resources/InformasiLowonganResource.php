<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InformasiLowonganResource\Pages\ListInformasiLowongans;
use App\Filament\Resources\InformasiLowonganResource\Pages\CreateInformasiLowongan;
use App\Filament\Resources\InformasiLowonganResource\Pages\EditInformasiLowongan;
use App\Models\InformasiLowongan;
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
                Card::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('judul')
                                    ->label('Judul Lowongan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan judul lowongan'),
                                
                                DatePicker::make('tanggal')
                                    ->label('Tanggal')
                                    ->required()
                                    ->default(now())
                                    ->maxDate(now())
                                    ->displayFormat('d/m/Y'),
                                
                                Select::make('jenis_lowongan')
                                    ->label('Jenis Lowongan')
                                    ->required()
                                    ->options([
                                        'dalam_negeri' => 'Dalam Negeri',
                                        'luar_negeri' => 'Luar Negeri',
                                    ])
                                    ->default('dalam_negeri'),
                            ]),
                            
                        RichEditor::make('deskripsi')
                            ->label('Deskripsi')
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
                            ->maxLength(65535)
                            ->placeholder('Deskripsi lowongan pekerjaan'),
                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                    
                BadgeColumn::make('jenis_lowongan')
                    ->label('Jenis Lowongan')
                    ->colors([
                        'primary' => fn ($state): bool => $state === 'luar_negeri',
                        'success' => fn ($state): bool => $state === 'dalam_negeri',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                        default => $state,
                    })
                    ->sortable(),
                    
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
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
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('jenis_lowongan')
                    ->label('Jenis Lowongan')
                    ->options([
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                    ]),
                    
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
                            Log::error('Error in InformasiLowonganResource filter: ' . $e->getMessage());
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
