<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Widgets\CategoryBreakdownChart;
use App\Filament\Widgets\CountyBreakdownTable;
use App\Filament\Widgets\GenderBreakdownChart;
use App\Filament\Widgets\RecentApplicationsTable;
use App\Filament\Widgets\RegistrationsChart;
use App\Filament\Widgets\RegistrationStatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    /** @return array<int, class-string> */
    public function getWidgets(): array
    {
        return [
            RegistrationStatsOverview::class,
            RegistrationsChart::class,
            CategoryBreakdownChart::class,
            RecentApplicationsTable::class,
            GenderBreakdownChart::class,
            CountyBreakdownTable::class,
        ];
    }

    /** @return array<int, int> */
    public function getColumns(): int|array
    {
        return 3;
    }
}
