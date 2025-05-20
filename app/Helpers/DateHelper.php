<?php

namespace App\Helpers;

class DateHelper
{
    public static function indonesianDate($date, $showDay = true)
    {
        if (is_null($date)) {
            return '-';
        }
        
        $dayName = [
            'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
        ];
        
        $monthName = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $date = is_string($date) ? strtotime($date) : $date->getTimestamp();
        $day = $dayName[date('w', $date)];
        $dateNum = date('j', $date);
        $month = $monthName[date('n', $date)];
        $year = date('Y', $date);
        
        if ($showDay) {
            return "$day, $dateNum $month $year";
        }
        
        return "$dateNum $month $year";
    }
}
