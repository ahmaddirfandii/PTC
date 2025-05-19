<?php

namespace App\Filament\Resources\ForgotPasswordRequestResource\Pages;

use App\Filament\Resources\ForgotPasswordRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListForgotPasswordRequests extends ListRecords
{
    protected static string $resource = ForgotPasswordRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
