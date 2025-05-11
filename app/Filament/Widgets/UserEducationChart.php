<?php

// app/Filament/Widgets/UserEducationChart.php
namespace App\Filament\Widgets;

use App\Models\Kuesioner;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class UserEducationChart extends ApexChartWidget
{
    protected static ?string $heading = 'Sebaran Pendidikan User';
    protected static ?string $pollingInterval = '10s';

    protected function getOptions(): array
    {
        // Ambil hanya latar belakang pendidikan TERBARU per user
        $latestKuesioner = Kuesioner::select('user_id', 'latar_belakang_pendidikan', 'created_at')
            ->orderBy('user_id')
            ->orderByDesc('created_at')
            ->get()
            ->unique('user_id');

        // Daftar pendidikan berurutan
        $educationOrder = [
            'Tidak Tamat SD',
            'Tamat SD',
            'Tamat SMP',
            'Tamat SMA/SMK',
            'D1',
            'D2',
            'D3',
            'S1',
            'S2',
            'S3/Doktor',
        ];
        $educationCounts = array_fill_keys($educationOrder, 0);

        foreach ($latestKuesioner as $kuesioner) {
            $ed = $kuesioner->latar_belakang_pendidikan;
            if (isset($educationCounts[$ed])) {
                $educationCounts[$ed]++;
            } else if (!empty($ed)) {
                // Untuk pendidikan di luar list
                $educationCounts[$ed] = 1;
            }
        }

        // Hapus yang 0 agar chart lebih bersih
        $filtered = array_filter($educationCounts, fn($v) => $v > 0);

        return [
            'chart' => ['type' => 'bar', 'height' => 300],
            'series' => [[
                'name' => 'Jumlah',
                'data' => array_values($filtered),
            ]],
            'labels' => array_keys($filtered),
            'xaxis' => [
                'categories' => array_keys($filtered),
            ],
            'colors' => ['#2E93fA'],
            'legend' => ['position' => 'bottom'],
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(value) { return value + " orang"; }'
                ]
            ],
        ];
    }
}