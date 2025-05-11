<?php
namespace App\Filament\Widgets;

use App\Models\Kuesioner;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TopUserSkillsChart extends ApexChartWidget
{
    protected static ?string $heading = 'Top Skill Diharapkan User';
    protected static ?string $pollingInterval = '10s';

    protected function getOptions(): array
    {
        // Ambil data terbaru per user
        $latestKuesioner = Kuesioner::select('user_id', 'keterampilan_diharapkan', 'created_at')
            ->orderBy('user_id')
            ->orderByDesc('created_at')
            ->get()
            ->unique('user_id');

        $skillExpected = [];
        foreach ($latestKuesioner as $kuesioner) {
            // Asumsikan skill dipisah koma/strip/; dan spasi
            $expected = preg_split('/[;,\-\n]+/', $kuesioner->keterampilan_diharapkan ?? '', -1, PREG_SPLIT_NO_EMPTY);
            foreach ($expected as $s) {
                $skill = trim(mb_strtolower($s));
                if ($skill !== '') $skillExpected[$skill] = ($skillExpected[$skill] ?? 0) + 1;
            }
        }
        // Gabungkan skill yang sama (case insensitive), lalu kapitalisasi awal kata
        $skillExpectedUcwords = [];
        foreach ($skillExpected as $k => $v) {
            $label = ucwords($k);
            $skillExpectedUcwords[$label] = ($skillExpectedUcwords[$label] ?? 0) + $v;
        }
        arsort($skillExpectedUcwords);
        $topSkill = array_slice($skillExpectedUcwords, 0, 10, true);
        $labels = array_keys($topSkill);
        $data = array_values($topSkill);
        return [
            'chart' => ['type' => 'bar', 'height' => 300],
            'series' => [[
                'name' => 'Diharapkan',
                'data' => $data,
            ]],
            'labels' => $labels,
            'xaxis' => [
                'categories' => $labels,
            ],
            'colors' => ['#fdcb6e'],
            'legend' => ['position' => 'bottom'],
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(value) { return value + " user"; }'
                ]
            ],
        ];
    }
}

