<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\FeaturesOverview;
use Filament\Inertia\Pages\Dashboard as BaseDashboard;
use Filament\Inertia\Widgets\AccountWidget;
use Filament\Inertia\Widgets\FilamentInfoWidget;

class Dashboard extends BaseDashboard
{
    protected static ?int $navigationSort = -2;

    protected static ?string $title = 'Welcome';

    protected ?string $heading = 'Welcome to the Filament Demo!';

    public function getWidgets(): array
    {
        return [
            AccountWidget::class,
            FilamentInfoWidget::class,
            FeaturesOverview::class,
        ];
    }
}
