<?php
namespace App\Providers\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
class AdminPanelProvider extends PanelProvider { public function panel(Panel $panel): Panel { return $panel->default()->id('admin')->path('admin')->login()->pages([Dashboard::class])->authMiddleware([Authenticate::class]); } }
