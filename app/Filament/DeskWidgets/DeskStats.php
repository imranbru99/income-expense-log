<?php

namespace App\Filament\DeskWidgets;

use App\Models\CashFlowRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Flow', (string) CashFlowRow::query()->count())
                ->description('Flowbook records')
                ->color('primary'),
        ];
    }
}
