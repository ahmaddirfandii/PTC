<?php

namespace App\Filament\Resources\ForgotPasswordRequestResource\Pages;

use App\Filament\Resources\ForgotPasswordRequestResource;
use App\Models\ForgotPasswordRequest;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListForgotPasswordRequests extends ListRecords
{
    protected static string $resource = ForgotPasswordRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): Builder
    {
        return ForgotPasswordRequest::withoutGlobalScopes()
            ->select('forgot_password_requests.*')
            ->distinct();
    }
}
