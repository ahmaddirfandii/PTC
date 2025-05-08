<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{

    protected static string $resource = 'App\Filament\Resources\UserResource';

    public static function route(string $path): \Filament\Resources\Pages\PageRegistration
    {
        return parent::route($path);
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'User berhasil dibuat';
    }
}
