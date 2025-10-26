<?php

namespace App\Filament\Pages;

use App\Models\LamaranLowongan;
use App\Models\InformasiLowongan;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\DB;

class AcceptedApplicants extends Page implements \Filament\Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;
    
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pelamar Diterima';
    protected static ?string $navigationGroup = 'Lowongan Kerja';
    protected static string $view = 'filament.pages.accepted-applicants';

    protected function getTableQuery(): Builder
    {
        return LamaranLowongan::query()
            ->where('approval_status', 'accepted')
            ->with(['user', 'lowongan.hrd.user']);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('lowongan.judul')
                ->label('Lowongan')
                ->searchable()
                ->sortable(),
                
            Tables\Columns\TextColumn::make('user.name')
                ->label('Nama Pelamar')
                ->searchable()
                ->sortable(),
                
            Tables\Columns\TextColumn::make('user.email')
                ->label('Email')
                ->searchable(),
                
            Tables\Columns\TextColumn::make('lowongan.hrd.user.name')
                ->label('HRD')
                ->searchable(),
                
            Tables\Columns\TextColumn::make('approved_at')
                ->label('Diterima Pada')
                ->dateTime('d M Y H:i')
                ->sortable(),
                
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'success' => 'accepted',
                ])
                ->formatStateUsing(fn (string $state): string => __(ucfirst($state))),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('lowongan_id')
                ->label('Filter Berdasarkan Lowongan')
                ->options(
                    InformasiLowongan::pluck('judul', 'id')->toArray()
                )
                ->query(function (Builder $query, array $data) {
                    if (!empty($data['value'])) {
                        $query->where('lowongan_id', $data['value']);
                    }
                }),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [];
    }

    protected function getHeaderWidgets(): array
    {
        return [];
    }
}
