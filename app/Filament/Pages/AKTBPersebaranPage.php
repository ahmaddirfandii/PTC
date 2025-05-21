<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;

class AKTBPersebaranPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Persebaran AKTB';
    protected static ?string $title = 'Persebaran AKTB';
    protected static ?string $slug = 'aktb-persebaran';
    
    // Tetapkan prioritas pada menu navigasi
    protected static ?int $navigationSort = 3;
    
    // Posisikan di grup Statistik
    protected static ?string $navigationGroup = 'Statistik';
    
    protected static string $view = 'filament.pages.aktb-persebaran-page';
    
    /**
     * Kelurahan mapping di setiap kecamatan.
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
     * Data untuk chart - diprepare saat mount page 
     */
    public array $series = [];
    public array $drilldownSeries = [];
    
    /**
     * Mount/init function yang dipanggil saat page di-render
     */
    public function mount(): void
    {
        $this->prepareChartData();
    }
    
    /**
     * Menyiapkan data chart utama & drilldown dalam format Highcharts.
     */
    protected function prepareChartData(): void
    {
        // Ambil seluruh user kategori AKTB & role user
        $users = User::query()
            ->select(['domisili_kecamatan', 'domisili_kelurahan'])
            ->where('role', 'user')
            ->where('kategori_kerja', 'AKTB')
            ->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])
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
                'name' => "AKTB $kecamatan",
                'data' => $drillData,
            ];
        }
    }
}
