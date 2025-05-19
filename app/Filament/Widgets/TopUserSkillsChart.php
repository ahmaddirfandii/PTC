<?php
namespace App\Filament\Widgets;

use App\Models\Kuesioner;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TopUserSkillsChart extends ApexChartWidget
{
    protected static ?string $heading = '10 Keterampilan Paling Sering Diharapkan';
    protected static ?string $description = 'Daftar keterampilan yang paling sering diharapkan oleh pengguna';
    protected static ?string $maxHeight = '400px';
    protected static ?string $pollingInterval = '10s';
    protected static ?int $sort = 4;

    protected function getOptions(): array
    {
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
                return $this->getEmptyChartOptions('Belum ada data keterampilan yang diharapkan');
            }

            $skillExpected = [];
            $totalSkills = 0;

            foreach ($latestKuesioner as $kuesioner) {
                // Asumsikan skill dipisah koma/strip/; dan spasi
                $expected = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_diharapkan, -1, PREG_SPLIT_NO_EMPTY);
                
                foreach ($expected as $s) {
                    $skill = trim($s);
                    if (!empty($skill)) {
                        $skillLower = mb_strtolower($skill);
                        if (!isset($skillExpected[$skillLower])) {
                            $skillExpected[$skillLower] = [
                                'label' => ucwords($skill),
                                'count' => 0
                            ];
                        }
                        $skillExpected[$skillLower]['count']++;
                        $totalSkills++;
                    }
                }
            }


            if (empty($skillExpected)) {
                return $this->getEmptyChartOptions('Format keterampilan tidak valid');
            }

            // Urutkan berdasarkan jumlah terbanyak
            usort($skillExpected, function($a, $b) {
                return $b['count'] - $a['count'];
            });

            // Ambil 10 teratas
            $topSkills = array_slice($skillExpected, 0, 10);

            $labels = array_column($topSkills, 'label');
            $data = array_column($topSkills, 'count');

            // Warna gradien untuk chart
            $colors = [
                '#FF9F43', '#FF6B6B', '#48DBFB', '#6C5CE7', '#00B894',
                '#FDCB6E', '#E17055', '#D63031', '#6C5CE7', '#00B894'
            ];

            return [
                'chart' => [
                    'type' => 'bar',
                    'height' => 350,
                    'toolbar' => ['show' => true],
                    'fontFamily' => 'Inter, sans-serif',
                    'foreColor' => '#64748B',
                    'animations' => [
                        'enabled' => true,
                        'easing' => 'easeinout',
                        'speed' => 800,
                    ],
                ],
                'plotOptions' => [
                    'bar' => [
                        'horizontal' => true,
                        'barHeight' => '70%',
                        'distributed' => true,
                        'borderRadius' => 4,
                        'dataLabels' => [
                            'position' => 'top',
                        ],
                    ]
                ],
                'series' => [[
                    'name' => 'Jumlah User',
                    'data' => $data,
                ]],
                'xaxis' => [
                    'categories' => $labels,
                    'title' => [
                        'text' => 'Jumlah User',
                        'style' => [
                            'color' => '#64748B',
                            'fontSize' => '12px',
                            'fontWeight' => 400,
                        ]
                    ],
                    'axisBorder' => [
                        'show' => true,
                        'color' => '#E2E8F0',
                    ],
                    'axisTicks' => [
                        'show' => true,
                        'color' => '#E2E8F0',
                    ],
                ],
                'yaxis' => [
                    'title' => [
                        'text' => 'Keterampilan',
                        'style' => [
                            'color' => '#64748B',
                            'fontSize' => '12px',
                            'fontWeight' => 400,
                        ]
                    ],
                    'labels' => [
                        'style' => [
                            'colors' => '#4B5563',
                            'fontWeight' => 500,
                        ]
                    ]
                ],
                'colors' => $colors,
                'grid' => [
                    'borderColor' => '#F1F5F9',
                    'strokeDashArray' => 4,
                ],
                'legend' => [
                    'position' => 'bottom',
                    'horizontalAlign' => 'right',
                    'fontSize' => '14px',
                    'itemMargin' => [
                        'horizontal' => 12,
                        'vertical' => 8
                    ]
                ],
                'tooltip' => [
                    'enabled' => true,
                    'style' => [
                        'fontSize' => '14px',
                    ],
                    'y' => [
                        'formatter' => 'function(value) { return value + (value > 1 ? " pengguna" : " pengguna") + " menginginkan keterampilan ini"; }',
                    ],
                ],
                'dataLabels' => [
                    'enabled' => true,
                    'formatter' => 'function(val) { return val; }',
                    'style' => [
                        'fontSize' => '12px',
                        'fontWeight' => 600,
                        'colors' => ['#1E293B']
                    ],
                    'offsetX' => 10,
                ],
                'responsive' => [
                    [
                        'breakpoint' => 768,
                        'options' => [
                            'chart' => [
                                'height' => 500
                            ],
                            'plotOptions' => [
                                'bar' => [
                                    'horizontal' => true
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        } catch (\Exception $e) {
            return $this->getEmptyChartOptions('Terjadi kesalahan saat memuat data');
        }
    }

    protected function getEmptyChartOptions(string $message): array
    {
        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
                'toolbar' => ['show' => false],
                'animations' => ['enabled' => false]
            ],
            'series' => [[
                'name' => 'Tidak Ada Data',
                'data' => [],
            ]],
            'xaxis' => [
                'categories' => [],
                'labels' => ['show' => false],
                'axisBorder' => ['show' => false],
                'axisTicks' => ['show' => false]
            ],
            'yaxis' => [
                'labels' => ['show' => false],
                'axisBorder' => ['show' => false],
                'axisTicks' => ['show' => false]
            ],
            'grid' => [
                'show' => false,
                'padding' => [
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 0,
                    'left' => 0
                ]
            ],
            'annotations' => [
                'text' => $message,
                'position' => 'center',
                'style' => [
                    'color' => '#6b7280',
                    'fontSize' => '16px',
                    'fontWeight' => 500,
                    'cssClass' => 'apexcharts-text',
                    'fontFamily' => 'inherit'
                ]
            ],
            'tooltip' => ['enabled' => false],
            'dataLabels' => ['enabled' => false],
            'legend' => ['show' => false],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'columnWidth' => '60%',
                    'distributed' => true,
                    'dataLabels' => ['enabled' => false]
                ]
            ],
            'states' => [
                'hover' => ['filter' => ['type' => 'none']],
                'active' => ['filter' => ['type' => 'none']]
            ]
        ];
    }
}

