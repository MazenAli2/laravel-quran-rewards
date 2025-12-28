<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UsersCountWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'half';

    protected function getStats(): array
    {
        return [
            Stat::make('إجمالي المستخدمين', User::where('id', '!=', 1)->count())
                ->icon('heroicon-o-users'),
        ];
    }
}
