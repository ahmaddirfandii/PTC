<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\AcceptedApplicants;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Filament\Navigation\MenuItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->plugins([
                FilamentApexChartsPlugin::make() // Tambahkan ini
            ])          
            ->colors([
                'primary' => Color::Amber,
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Kembali ke Beranda')
                    ->url('/')
                    ->icon('heroicon-o-home')
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->resources([
                \App\Filament\Resources\ActivityLogResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
                \App\Filament\Pages\AcceptedApplicants::class,
                \App\Filament\Pages\AKBPersebaranPage::class,
                \App\Filament\Pages\AKTBPersebaranPage::class,
                \App\Filament\Pages\BAKPersebaranPage::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Urutan widget diatur secara manual di sini
                \App\Filament\Widgets\EmploymentChart::class,                    // 1
                \App\Filament\Widgets\UserRegistrationTrendChart::class,         // 2
                \App\Filament\Widgets\UserEducationChart::class,                 // 3
                \App\Filament\Widgets\TopUserSkillsChart::class,                 // 4
                \App\Filament\Widgets\LowonganStatsWidget::class,                // 5
                \App\Filament\Widgets\SeparatorWidget::class,                    // 6
                \App\Filament\Widgets\PengaduanStatsWidget::class,               // 7
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                \App\Http\Middleware\FilamentAdminRoleMiddleware::class,
                Authenticate::class,
            ]);
    }
}
