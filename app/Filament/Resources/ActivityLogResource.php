<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;


class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Super Admin';
    protected static ?string $navigationLabel = 'Log Aktivitas';
    protected static ?int $navigationSort = 99;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Waktu')->dateTime('d M Y H:i'),
                TextColumn::make('causer_id')->label('User ID'),
                BadgeColumn::make('causer_role')->label('Role'),
                BadgeColumn::make('event')->label('Aksi'),
                TextColumn::make('subject_type')->label('Tipe Data'),
                TextColumn::make('subject_id')->label('ID Data'),
                TextColumn::make('properties')
    ->label('Detail Perubahan')
    ->formatStateUsing(fn($state) => strlen($state) > 40 ? substr($state, 0, 40).'...' : $state)
    ->toggleable()
    ->extraAttributes(['class' => 'cursor-pointer text-blue-700 underline'])
    ->action(fn($record) => \Filament\Notifications\Notification::make()
        ->title('Detail Perubahan')
        ->body('<pre style="white-space:pre-wrap;word-break:break-all">'.e(json_encode(json_decode($record->properties), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)).'</pre>')
        ->send()),
            ])
            ->filters([
                SelectFilter::make('causer_role')->options([
                    'super_admin' => 'Super Admin',
                    'admin' => 'Admin',
                    'user' => 'User',
                ]),
                SelectFilter::make('event')->options([
                    'created' => 'Created',
                    'updated' => 'Updated',
                    'deleted' => 'Deleted',
                ]),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')->label('Dari'),
                        Forms\Components\DatePicker::make('created_until')->label('Sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
        ];
    }
}
