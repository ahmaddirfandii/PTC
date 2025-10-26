<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use App\Models\InformasiLowongan;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListInformasiLowongans extends ListRecords
{
    protected static string $resource = InformasiLowonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    
    public function getTabs(): array
    {
        return [
            'admin' => Tab::make('Lowongan Admin/Superadmin')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('admin_id')->whereNull('hrd_id'))
                ->icon('heroicon-o-user-circle'),
            'hrd' => Tab::make('Lowongan HRD')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('hrd_id'))
                ->icon('heroicon-o-building-office')
                ->badge(InformasiLowongan::whereNotNull('hrd_id')->count()),
        ];
    }
}
