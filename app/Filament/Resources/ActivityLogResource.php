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
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->searchable()
                    ->description(fn ($record) => $record->created_at->diffForHumans())
                    ->tooltip(fn ($record) => $record->created_at->format('l, d F Y H:i:s')),

                TextColumn::make('causer_id')->label('User ID'),
                BadgeColumn::make('causer_role')->label('Role'),
                BadgeColumn::make('event')->label('Aksi'),
                TextColumn::make('subject_type')->label('Tipe Data'),
                TextColumn::make('subject_id')->label('ID Data'),
                TextColumn::make('properties')
                    ->label('Detail Perubahan')
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            $state = json_encode($state);
                        }
                        return strlen($state) > 40 ? substr($state, 0, 40).'...' : $state;
                    })
                    ->toggleable()
                    ->extraAttributes(['class' => 'cursor-pointer text-blue-700 underline'])
                    ->action(function ($record) {
                        $properties = $record->properties;
                        
                        if (is_string($properties)) {
                            $properties = json_decode($properties, true) ?? [];
                        }
                        
                        $formatted = json_encode($properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Detail Perubahan')
                            ->body(
                                '<div class="space-y-2">' .
                                    '<div class="font-semibold">Aksi: ' . ucfirst($record->event) . '</div>' .
                                    '<pre class="mt-2 p-3 bg-gray-100 rounded overflow-auto text-sm">' . 
                                        e($formatted) . 
                                    '</pre>' .
                                '</div>'
                            )
                            ->send();
                    }),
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
