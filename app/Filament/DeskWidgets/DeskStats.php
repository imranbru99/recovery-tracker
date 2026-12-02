<?php

namespace App\Filament\DeskWidgets;

use App\Models\RecoveryDay;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Recovery', (string) RecoveryDay::query()->count())
                ->description('Recoverlog records')
                ->color('primary'),
        ];
    }
}
