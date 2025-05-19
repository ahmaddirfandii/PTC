<?php

namespace App\Filament\Widgets;

use App\Models\Pengaduan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PengaduanStatsWidget extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected static ?int $sort = 7;
    
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengaduan', Pengaduan::count())
                ->description('Jumlah total pengaduan')
                ->descriptionIcon('heroicon-o-inbox')
                ->color('primary'),
                
            Stat::make('Menunggu', Pengaduan::where('status', 'menunggu')->count())
                ->description('Belum diproses')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),
                
            Stat::make('Diproses', Pengaduan::where('status', 'diproses')->count())
                ->description('Sedang dalam penanganan')
                ->descriptionIcon('heroicon-o-cog-6-tooth')
                ->color('info'),
                
            Stat::make('Selesai', Pengaduan::where('status', 'selesai')->count())
                ->description('Sudah ditangani')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
                
            Stat::make('Bulan Ini', Pengaduan::whereMonth('created_at', now()->month)->count())
                ->description('Pengaduan baru bulan ini')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('primary'),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['admin', 'super_admin']);
    }
}
