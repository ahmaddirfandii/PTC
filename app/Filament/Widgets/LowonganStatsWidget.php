<?php

namespace App\Filament\Widgets;

use App\Models\InformasiLowongan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LowonganStatsWidget extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected static ?int $sort = 5;
    
    protected function getStats(): array
    {
        return [
            Stat::make('Total Lowongan', InformasiLowongan::count())
                ->description('Jumlah total lowongan')
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('primary'),
                
            Stat::make('Lowongan Aktif', InformasiLowongan::where('status', 'aktif')->count())
                ->description('Sedang berlangsung')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
                
            Stat::make('Kadaluarsa', InformasiLowongan::where('status', 'tidak_aktif')->count())
                ->description('Sudah berakhir')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
                
            // Statistik Draft dihapus sesuai permintaan
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['admin', 'super_admin']);
    }
}
