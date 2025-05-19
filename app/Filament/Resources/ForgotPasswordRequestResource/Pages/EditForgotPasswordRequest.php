<?php

namespace App\Filament\Resources\ForgotPasswordRequestResource\Pages;

use App\Filament\Resources\ForgotPasswordRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditForgotPasswordRequest extends EditRecord
{
    protected static string $resource = ForgotPasswordRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
