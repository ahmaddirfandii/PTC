<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class SeparatorWidget extends Widget
{
    protected static string $view = 'filament.widgets.separator-widget';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 99;
    
    public static function canView(): bool
    {
        return auth()->user()->hasRole(['admin', 'super_admin']);
    }
}
