<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\EmploymentChart;
use App\Filament\Widgets\UserEducationChart;
use App\Filament\Widgets\UserRegistrationTrendChart;
use App\Filament\Widgets\TopUserSkillsChart;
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
