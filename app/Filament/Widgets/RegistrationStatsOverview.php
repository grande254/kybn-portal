<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\Organization;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class RegistrationStatsOverview extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = 4;

    /** @return array<int, Stat> */
    protected function getStats(): array
    {
        $approvedMembers = Member::query()->where('status', MemberStatus::Approved);
        $approvedOrganizations = Organization::query()->where('status', MemberStatus::Approved);
        $countiesRepresented = DB::query()->fromSub(
            $approvedMembers->select('county_id')->whereNotNull('county_id')
                ->union($approvedOrganizations->select('county_id')->whereNotNull('county_id')),
            'approved_counties',
        )->count();

        return [
            Stat::make('Total Applications', Member::query()->count() + Organization::query()->count())
                ->description('All time registrations')->icon('heroicon-o-document-text')->color('info'),
            Stat::make('Confirmed Members', Member::query()->where('status', MemberStatus::Approved)->count())
                ->description('Active network')->icon('heroicon-o-check-badge')->color('success'),
            Stat::make('Counties Represented', $countiesRepresented)
                ->description('Geographic reach')->icon('heroicon-o-map')->color('primary'),
            Stat::make('Pending Actions', Member::query()->where('status', MemberStatus::Pending)->count() + Organization::query()->where('status', MemberStatus::Pending)->count())
                ->description('Needs review')->icon('heroicon-o-clock')->color('warning'),
        ];
    }
}
