<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InformasiLowonganResource\Pages\ListInformasiLowongans;
use App\Filament\Resources\InformasiLowonganResource\Pages\CreateInformasiLowongan;
use App\Filament\Resources\InformasiLowonganResource\Pages\EditInformasiLowongan;
use App\Models\InformasiLowongan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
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

class InformasiLowonganResource extends Resource
{
    protected static ?string $model = InformasiLowongan::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Konten';
    protected static ?string $navigationLabel = 'Informasi Lowongan';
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
                Forms\Components\Section::make('Informasi Lowongan')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Lowongan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->required()
                            ->columnSpanFull()
                            ->maxLength(65535),
                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->required()
                            ->maxDate(now()),
                        Forms\Components\Select::make('jenis_lowongan')
                            ->label('Jenis Lowongan')
                            ->required()
                            ->options([
                                'dalam_negeri' => 'Dalam Negeri',
                                'luar_negeri' => 'Luar Negeri',
                            ]),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis_lowongan')
                    ->label('Jenis Lowongan')
                    ->enum([
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                    ])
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
            ->filters([
                SelectFilter::make('jenis_lowongan')
                    ->label('Jenis Lowongan')
                    ->options([
                        'dalam_negeri' => 'Dalam Negeri',
                        'luar_negeri' => 'Luar Negeri',
                    ]),
                SelectFilter::make('tanggal')
                    ->label('Tanggal')
                    ->date(),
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
