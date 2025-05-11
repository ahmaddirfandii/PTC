<?php
namespace App\Filament\Widgets;

use App\Models\User;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Carbon;

class UserRegistrationTrendChart extends ApexChartWidget
{
    protected static ?string $heading = 'Tren Pendaftaran User per Bulan';
    protected static ?string $pollingInterval = '10s';

    protected function getOptions(): array
    {
        $startMonth = now()->subMonths(11)->startOfMonth();
        $endMonth = now()->endOfMonth();
        $months = collect();
        $period = new \DatePeriod($startMonth, new \DateInterval('P1M'), $endMonth->addMonth());
        foreach ($period as $dt) {
            $months->push($dt->format('Y-m'));
        }

        $userCounts = User::where('role', 'user')
            ->whereBetween('created_at', [$startMonth, $endMonth])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $seriesData = [];
        foreach ($months as $m) {
            $seriesData[] = $userCounts[$m] ?? 0;
        }

        return [
            'chart' => ['type' => 'line', 'height' => 300],
            'series' => [[
                'name' => 'User Baru',
                'data' => $seriesData,
            ]],
            'labels' => $months->toArray(),
            'xaxis' => [
                'categories' => $months->toArray(),
                'labels' => ['rotate' => -45],
            ],
            'colors' => ['#00b894'],
            'legend' => ['position' => 'bottom'],
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(value) { return value + " user"; }'
                ]
            ],
        ];
    }
}
