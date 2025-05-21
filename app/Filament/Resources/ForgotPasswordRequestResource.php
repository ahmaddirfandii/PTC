<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ForgotPasswordRequestResource\Pages;
use App\Filament\Resources\ForgotPasswordRequestResource\RelationManagers;
use App\Models\ForgotPasswordRequest;
use App\Models\User;
use App\Services\ActivityLogService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Notifications\PasswordResetNotification;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class ForgotPasswordRequestResource extends Resource
{
    protected static ?string $model = ForgotPasswordRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Reset Password Pengguna';
    protected static ?string $pluralLabel = 'Reset Password Pengguna';
    protected static ?string $pluralModelLabel = 'Reset Password Pengguna';
    protected static ?string $singularLabel = 'Reset Password Pengguna';
    protected static ?string $singularModelLabel = 'Reset Password Pengguna';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->maxLength(16)
                    ->disabled()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required()
                    ->disabled()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('nomor_telepon')
                    ->label('Nomor Telepon')
                    ->required()
                    ->disabled()
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('nomor_telepon')
                    ->label('Nomor Telepon')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('ktp_file')
                    ->label('Lampiran KTP')
                    ->formatStateUsing(fn ($record) => '<div class="flex items-center space-x-2">
                        <span class="text-sm">Lampiran KTP</span>
                        <a href="' . asset('storage/' . $record->ktp_file) . '" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">Lihat</a>
                    </div>')
                    ->html(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function (Model $record) {
                        ActivityLogService::logCustom(
                            'updated',
                            'ForgotPasswordRequest',
                            $record->id,
                            [
                                'message' => 'Permintaan reset password diperbarui',
                                'status' => $record->status,
                                'user_id' => $record->user_id,
                                'user_name' => $record->nama_lengkap,
                            ]
                        );
                    }),
                Tables\Actions\Action::make('reset_password')
                    ->label('Reset Password')
                    ->color('success')
                    ->icon('heroicon-o-key')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password User')
                    ->modalSubheading('Apakah Anda yakin ingin mereset password user ini?')
                    ->modalIcon('heroicon-o-key')
                    ->action(function (Tables\Actions\Action $action, ForgotPasswordRequest $record) {
                        $user = $record->user;
                        if ($user) {
                            $newPassword = Str::random(8);
                            $user->password = Hash::make($newPassword);
                            $user->save();

                            // Log the password reset
                            ActivityLogService::logCustom(
                                'password_reset',
                                'User',
                                $user->id,
                                [
                                    'message' => 'Password user berhasil direset',
                                    'reset_by' => Auth::user()->nama_lengkap,
                                    'reset_at' => now()->toDateTimeString(),
                                ]
                            );

                            // Update request status
                            $record->status = 'approved';
                            $record->keterangan = 'Password berhasil direset';
                            $record->password_terakhir = $newPassword;
                            $record->reset_by = Auth::user()->nama_lengkap;
                            $record->reset_at = now();
                            $record->save();

                            // Log the request update
                            ActivityLogService::logCustom(
                                'updated',
                                'ForgotPasswordRequest',
                                $record->id,
                                [
                                    'message' => 'Status permintaan reset password diubah menjadi approved',
                                    'status' => 'approved',
                                    'user_id' => $user->id,
                                    'user_name' => $user->nama_lengkap,
                                ]
                            );

                            // Prepare message for admin
                            $message = "Password berhasil direset untuk user {$user->nama_lengkap} (NIK: {$user->nik})\n";
                            $message .= "Password baru: {$newPassword}\n";
                            $message .= "Direset oleh: " . Auth::user()->nama_lengkap . "\n";
                            $message .= "Waktu reset: " . now()->format('d/m/Y H:i:s');

                            // Send notification
                            \Filament\Notifications\Notification::make()
                                ->title('Password Berhasil Direset')
                                ->body($message)
                                ->success()
                                ->send();

                            return $action->redirect(route('filament.admin.pages.dashboard'));
                        }
                    })
                    ->visible(function (ForgotPasswordRequest $record) {
                        return $record->status === 'pending' && $record->user_id !== null;
                    }),
                Tables\Actions\DeleteAction::make()
                    ->after(function (Model $record) {
                        ActivityLogService::logCustom(
                            'deleted',
                            'ForgotPasswordRequest',
                            $record->id,
                            [
                                'message' => 'Permintaan reset password dihapus',
                                'user_name' => $record->nama_lengkap,
                                'status' => $record->status,
                            ]
                        );
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function (Model $record) {
                            ActivityLogService::logCustom(
                                'deleted',
                                'ForgotPasswordRequest',
                                $record->id,
                                [
                                    'message' => 'Beberapa permintaan reset password dihapus',
                                    'action' => 'bulk_delete',
                                ]
                            );
                        }),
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
            'index' => Pages\ListForgotPasswordRequests::route('/'),
            'create' => Pages\CreateForgotPasswordRequest::route('/create'),
            'edit' => Pages\EditForgotPasswordRequest::route('/{record}/edit'),
        ];
    }

    public static function getActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
