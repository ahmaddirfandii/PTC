<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;

class BAKPersebaranPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Persebaran BAK';
    protected static ?string $title = 'Persebaran BAK';
    protected static ?string $slug = 'bak-persebaran';
    
    // Tetapkan prioritas pada menu navigasi
    protected static ?int $navigationSort = 4;
    
    // Posisikan di grup Statistik
    protected static ?string $navigationGroup = 'Statistik';
    
    protected static string $view = 'filament.pages.bak-persebaran-page';

    public function getData()
    {
        // Ambil data kecamatan
        $kecamatanData = $this->getKecamatanData();
        
        // Ambil data kelurahan
        $kelurahanData = $this->getKelurahanData();
        
        return [
            'kecamatan' => $kecamatanData,
            'kelurahan' => $kelurahanData
        ];
    }

    private function getKecamatanData()
    {
        // Daftar kecamatan di Parepare
        $kecamatanList = [
            'Bacukiki',
            'Bacukiki Barat',
            'Soreang',
            'Ujung',
        ];
        
        $result = [];
        
        foreach ($kecamatanList as $kecamatan) {
            // Ambil seluruh user kategori BAK (Bukan Angkatan Kerja) & role user
            $count = User::where('role', 'user')
                ->where('kategori_kerja', 'BAK') // BAK = Semua usia kerja (AKB + AKTB)
                ->where('domisili_kecamatan', $kecamatan)
                ->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])
                ->count();
            
            $result[] = [
                'name' => $kecamatan,
                'y' => $count,
                'drilldown' => $kecamatan
            ];
        }
        
        return $result;
    }
    
    private function getKelurahanData()
    {
        // Data kelurahan per kecamatan
        $kelurahanPerKecamatan = [
            'Bacukiki' => ['Lompoe', 'Watang Bacukiki', 'Lemoe', 'Galung Maloang'],
            'Bacukiki Barat' => ['Bumi Harapan', 'Cappa Galung', 'Kampung Baru', 'Sumpang Minangae', 'Tiro Sompe'],
            'Soreang' => ['Bukit Harapan', 'Bukit Indah', 'Kampung Pisang', 'Lakessi', 'Ujung Baru', 'Ujung Lare'],
            'Ujung' => ['Labukkang', 'Lapadde', 'Mallusetasi', 'Ujung Bulu', 'Ujung Sabbang']
        ];
        
        $result = [];
        
        foreach ($kelurahanPerKecamatan as $kecamatan => $kelurahans) {
            $data = [];
            
            foreach ($kelurahans as $kelurahan) {
                $count = User::where('role', 'user')
                    ->where('kategori_kerja', 'BAK')
                    ->where('domisili_kecamatan', $kecamatan)
                    ->where('domisili_kelurahan', $kelurahan)
                    ->whereNotIn('role', ['admin', 'superadmin', 'kadis', 'kabid'])
                    ->count();
                
                $data[] = [
                    'name' => "BAK $kelurahan",
                    'y' => $count
                ];
            }
            
            $result[] = [
                'name' => $kecamatan,
                'id' => $kecamatan,
                'data' => $data
            ];
        }
        
        return $result;
    }
}
