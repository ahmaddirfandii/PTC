<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

class HighchartsAKBPersebaran extends Widget
{
    // Definisikan view yang akan digunakan
    protected static string $view = 'filament.widgets.highcharts-akb-persebaran';
    
    // Set judul widget
    protected static ?string $heading = 'Sebaran AKB per Kecamatan';
    
    // Tetapkan posisi dan kolom
    protected int | string | array $columnSpan = 'full';
    
    // Tetapkan prioritas widget agar tampil di bagian atas
    protected static ?int $sort = 2;

    /**
     * Kelurahan mapping di setiap kecamatan.
     * Digunakan untuk memastikan urutan & memudahkan extend di kemudian hari.
     */
    public const KELURAHAN_DATA = [
        'Bacukiki' => [
            'Galung Maloang', 'Lemoe', 'Lompoe', 'Watang Bacukiki'
        ],
        'Bacukiki Barat' => [
            'Bumi Harapan', 'Cappa Galung', 'Kampung Baru', 'Lumpue', 'Sumpang Minangae', 'Tiro Sompe'
        ],
        'Soreang' => [
            'Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare', 'Watang Soreang'
        ],
        'Ujung' => [
            'Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang'
        ],
    ];

    /**
     * Data untuk chart - diprepare saat mount widget 
     */
    public array $series = [];
    public array $drilldownSeries = [];
    
    /**
     * Mount/init function
     */
    public function mount(): void
    {
        $this->prepareChartData();
    }
    
    /**
     * Data yang akan dilempar ke view
     */
    protected function getViewData(): array
    {
        return [
            'series' => $this->series,
            'drilldownSeries' => $this->drilldownSeries,
        ];
    }
    
    /**
     * Menyiapkan data untuk chart utama dan drilldown
     */
    protected function prepareChartData(): void
    {
        // Ambil seluruh user kategori AKB & role user
        $users = User::query()
            ->select(['domisili_kecamatan', 'domisili_kelurahan'])
            ->where('role', 'user')
            ->where('kategori_kerja', 'AKB')
            ->get();

        // Buat struktur penampung dengan default 0 untuk setiap kelurahan
        $counts = [];
        foreach (self::KELURAHAN_DATA as $kecamatan => $kelurahans) {
            foreach ($kelurahans as $kelurahan) {
                $counts[$kecamatan][$kelurahan] = 0;
            }
        }

        // Iterasi data pengguna & lakukan perhitungan
        foreach ($users as $user) {
            $kec = $user->domisili_kecamatan;
            $kel = $user->domisili_kelurahan;

            // Abaikan data yang tidak terdaftar di mapping
            if (isset($counts[$kec][$kel])) {
                $counts[$kec][$kel]++;
            }
        }

        // Susun data Highcharts
        foreach ($counts as $kecamatan => $kelurahanCounts) {
            $totalInKecamatan = array_sum($kelurahanCounts);

            $this->series[] = [
                'name'      => $kecamatan,
                'y'         => $totalInKecamatan,
                'drilldown' => $kecamatan,
            ];

            // Drilldown per kelurahan
            $drillData = [];
            foreach ($kelurahanCounts as $kelurahan => $value) {
                $drillData[] = [$kelurahan, $value];
            }

            $this->drilldownSeries[] = [
                'id'   => $kecamatan,
                'name' => "AKB $kecamatan",
                'data' => $drillData,
            ];
        }
    }
}
