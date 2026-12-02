<?php

namespace App\Filament\DeskWidgets;

use App\Models\TalmudClass;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Classes', (string) TalmudClass::query()->count())
                ->description('Talmudhour')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Judaism')
                ->color('success'),
        ];
    }
}
