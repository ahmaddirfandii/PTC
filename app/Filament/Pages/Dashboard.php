<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\EmploymentChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    // Override untuk menentukan widget yang tampil pada Dashboard
    protected function getHeaderWidgets(): array
    {
        return [
            EmploymentChart::class,
            UserEducationChart::class,
            UserRegistrationTrendChart::class,
            TopUserSkillsChart::class,
        ];
    }
}
