<?php

// app/Filament/Widgets/TopUserSkillsChart.php
namespace App\Filament\Widgets;

use App\Models\Kuesioner;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TopUserSkillsChart extends ApexChartWidget
{
    protected static ?string $heading = 'Keterampilan Paling Diharapkan';
    protected static ?string $description = 'Daftar keterampilan yang paling sering diharapkan oleh pengguna';
    protected static ?string $pollingInterval = '10s';
    protected static ?int $sort = 4;

    protected function getOptions(): array
    {
        \Log::info('Memuat data keterampilan yang diharapkan...');
        try {
            // Ambil data terbaru per user
            $latestKuesioner = Kuesioner::select('user_id', 'keterampilan_diharapkan', 'created_at')
                ->whereNotNull('keterampilan_diharapkan')
                ->where('keterampilan_diharapkan', '!=', '')
                ->orderBy('user_id')
                ->orderByDesc('created_at')
                ->get()
                ->unique('user_id');

            if ($latestKuesioner->isEmpty()) {
                \Log::warning('Tidak ada data keterampilan yang diharapkan');
                return $this->getEmptyChartOptions('Belum ada data keterampilan yang diharapkan');
            }

            // Inisialisasi array untuk menyimpan keterampilan
            $skillCounts = [];

            foreach ($latestKuesioner as $kuesioner) {
                // Asumsikan skill dipisah koma/strip/; dan spasi
                $expected = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_diharapkan, -1, PREG_SPLIT_NO_EMPTY);
                
                foreach ($expected as $s) {
                    $skill = trim($s);
                    if (!empty($skill)) {
                        // Standarisasi format keterampilan
                        $skillFormatted = ucwords(mb_strtolower($skill));
                        
                        if (!isset($skillCounts[$skillFormatted])) {
                            $skillCounts[$skillFormatted] = 0;
                        }
                        $skillCounts[$skillFormatted]++;
                    }
                }
            }

            if (empty($skillCounts)) {
                \Log::warning('Format keterampilan tidak valid');
                return $this->getEmptyChartOptions('Format keterampilan tidak valid');
            }

            // Urutkan berdasarkan jumlah terbanyak
            arsort($skillCounts);
            
            // Ambil 10 teratas
            $topSkills = array_slice($skillCounts, 0, 10, true);
            
            \Log::info('Data keterampilan ditemukan:', $topSkills);

            return [
                'chart' => ['type' => 'bar', 'height' => 300],
                'series' => [[
                    'name' => 'Jumlah',
                    'data' => array_values($topSkills),
                ]],
                'labels' => array_keys($topSkills),
                'xaxis' => [
                    'categories' => array_keys($topSkills),
                ],
                'colors' => ['#2E93fA'],
                'legend' => ['position' => 'bottom'],
                'plotOptions' => [
                    'bar' => [
                        'horizontal' => true,
                        'barHeight' => '70%',
                        'distributed' => false,
                        'borderRadius' => 4,
                    ]
                ],
                'tooltip' => [
                    'y' => [
                        'formatter' => 'function(value) { return value + " orang"; }'
                    ]
                ],
                'dataLabels' => [
                    'enabled' => true,
                    'offsetX' => 10,
                ],
            ];
        } catch (\Exception $e) {
            \Log::error('Error pada TopUserSkillsChart: ' . $e->getMessage());
            return $this->getEmptyChartOptions('Terjadi kesalahan saat memuat data');
        }
    }

    protected function getEmptyChartOptions(string $message): array
    {
        return [
            'chart' => ['type' => 'bar', 'height' => 300],
            'series' => [[
                'name' => 'Tidak Ada Data',
                'data' => [],
            ]],
            'labels' => [],
            'xaxis' => [
                'categories' => [],
            ],
            'colors' => ['#2E93fA'],
            'legend' => ['position' => 'bottom'],
            'annotations' => [
                'text' => $message,
                'align' => 'center',
                'verticalAlign' => 'middle',
                'style' => [
                    'color' => '#666',
                    'fontSize' => '14px',
                ]
            ],
            'tooltip' => [
                'enabled' => false
            ],
        ];
    }
}

