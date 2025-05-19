<?php

namespace App\Filament\Resources\ForgotPasswordRequestResource\Pages;

use App\Filament\Resources\ForgotPasswordRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewForgotPasswordRequest extends ViewRecord
{
    protected static string $resource = ForgotPasswordRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
