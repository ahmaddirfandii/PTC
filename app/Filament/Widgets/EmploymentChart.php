<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class EmploymentChart extends ApexChartWidget
{
    protected static ?string $heading = 'Statistik Ketenagakerjaan';
    protected static ?string $pollingInterval = '10s';
    protected static ?int $sort = 1;

    protected function getOptions(): array
    {
        // First, get all regular user data
        $regularUsers = User::where('role', 'user')
            ->whereNotIn('role', ['admin', 'super_admin'])
            ->get();

        // Initialize arrays to store our data
        $series = [];
        $labels = [];
        $colors = [];
        $colorPool = ['#808080', '#2E93fA', '#Ff0000', '#FF9800', '#9C27B0', '#3F51B5', '#607D8B', '#795548', '#E91E63'];
        $colorIndex = 0;
        $categoryCounts = [];

        // Process each regular user
        foreach ($regularUsers as $user) {
            if ($user->kategori_kerja) {
                $category = strtoupper($user->kategori_kerja);
                if (!isset($categoryCounts[$category])) {
                    $categoryCounts[$category] = 0;
                }
                $categoryCounts[$category]++;
            }
        }

        // Handle BAK first
        if (isset($categoryCounts['BAK'])) {
            $series[] = $categoryCounts['BAK'];
            $labels[] = 'Bukan Angkatan Kerja (BAK)';
            $colors[] = $colorPool[$colorIndex++ % count($colorPool)];
            unset($categoryCounts['BAK']);
        }

        // Handle AKB and AKTB
        foreach (['AKB' => 'Angkatan Kerja Bekerja (AKB)', 'AKTB' => 'Angkatan Kerja Tidak Bekerja (AKTB)'] as $key => $label) {
            if (isset($categoryCounts[$key])) {
                $series[] = $categoryCounts[$key];
                $labels[] = $label;
                $colors[] = $colorPool[$colorIndex++ % count($colorPool)];
                unset($categoryCounts[$key]);
            }
        }

        // Tambahkan kategori lain
        foreach ($categoryCounts as $kategori => $jumlah) {
            $series[] = $jumlah;
            $labels[] = ucwords($kategori);
            $colors[] = $colorPool[$colorIndex++ % count($colorPool)];
        }

        if (empty($series)) {
            return [
                'chart' => [
                    'type' => 'donut', 
                    'height' => 300,
                    'toolbar' => ['show' => false]
                ],
                'series' => [1],
                'labels' => ['Tidak ada data'],
                'colors' => ['#e5e7eb'],
                'legend' => ['show' => false],
                'plotOptions' => [
                    'pie' => [
                        'donut' => [
                            'labels' => [
                                'show' => true,
                                'name' => [
                                    'show' => true,
                                    'fontSize' => '16px',
                                    'fontWeight' => 600,
                                    'color' => '#6b7280',
                                    'offsetY' => 20
                                ],
                                'value' => [
                                    'show' => false
                                ],
                                'total' => [
                                    'show' => true,
                                    'label' => 'Tidak ada data',
                                    'color' => '#6b7280',
                                    'fontSize' => '14px',
                                    'fontWeight' => 400
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        }

        return [
            'chart' => ['type' => 'donut', 'height' => 300],
            'series' => $series,
            'labels' => $labels,
            'colors' => $colors,
            'legend' => ['position' => 'bottom'],
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(value) { return value + " orang"; }'
                ]
            ],
        ];
    }
}
