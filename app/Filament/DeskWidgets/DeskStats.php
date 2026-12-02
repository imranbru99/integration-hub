<?php

namespace App\Filament\DeskWidgets;

use App\Models\Integration;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Integrations', (string) Integration::query()->count())
                ->description('Integrations records')
                ->color('primary'),
        ];
    }
}
