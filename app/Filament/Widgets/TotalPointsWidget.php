<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalPointsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'half';

    protected function getStats(): array
    {
        return [
            Stat::make('مجموع النقاط', User::where('id', '!=', 1)->sum('points'))
                ->icon('heroicon-o-currency-dollar'),
        ];
    }
}
