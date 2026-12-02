<?php

namespace App\Filament\DeskWidgets;

use App\Models\TimeBlock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Blocks', (string) TimeBlock::query()->count())
                ->description('Blockday records')
                ->color('primary'),
        ];
    }
}
