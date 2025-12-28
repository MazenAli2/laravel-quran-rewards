<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\UsersCountWidget;
use App\Filament\Widgets\TotalPointsWidget;
use App\Filament\Widgets\LatestUsersWidget;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            UsersCountWidget::class,
            TotalPointsWidget::class,
            LatestUsersWidget::class,
        ];
    }
}
