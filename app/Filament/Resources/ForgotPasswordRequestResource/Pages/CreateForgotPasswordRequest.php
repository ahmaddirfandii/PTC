<?php

namespace App\Filament\Resources\ForgotPasswordRequestResource\Pages;

use App\Filament\Resources\ForgotPasswordRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateForgotPasswordRequest extends CreateRecord
{
    protected static string $resource = ForgotPasswordRequestResource::class;
}
