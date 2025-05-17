<?php

namespace App\Services;

use App\Models\User;

class UserStatisticsService
{
    public function getPerWilayah()
    {
        return User::selectRaw('
            alamat as wilayah,
            COUNT(*) as total_penduduk,
            SUM(CASE WHEN kategori_kerja = "AKB" THEN 1 ELSE 0 END) as jumlah_akb,
            SUM(CASE WHEN kategori_kerja = "AKTB" THEN 1 ELSE 0 END) as jumlah_aktb,
            SUM(CASE WHEN kategori_kerja = "BAK" THEN 1 ELSE 0 END) as jumlah_bak,
            ROUND((SUM(CASE WHEN kategori_kerja = "AKB" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_akb,
            ROUND((SUM(CASE WHEN kategori_kerja = "AKTB" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_aktb,
            ROUND((SUM(CASE WHEN kategori_kerja = "BAK" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_bak
        ')
        ->groupBy('alamat')
        ->get();
    }

    public function getKeseluruhan()
    {
        return User::selectRaw('
            COUNT(*) as total_penduduk,
            SUM(CASE WHEN kategori_kerja = "AKB" THEN 1 ELSE 0 END) as jumlah_akb,
            SUM(CASE WHEN kategori_kerja = "AKTB" THEN 1 ELSE 0 END) as jumlah_aktb,
            SUM(CASE WHEN kategori_kerja = "BAK" THEN 1 ELSE 0 END) as jumlah_bak,
            ROUND((SUM(CASE WHEN kategori_kerja = "AKB" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_akb,
            ROUND((SUM(CASE WHEN kategori_kerja = "AKTB" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_aktb,
            ROUND((SUM(CASE WHEN kategori_kerja = "BAK" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as persentase_bak
        ')
        ->first();
    }
}
