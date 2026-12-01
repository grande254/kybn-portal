<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\MembershipCategory;
use App\Models\Member;
use Filament\Widgets\ChartWidget;

class CategoryBreakdownChart extends ChartWidget
{
    protected int|string|array $columnSpan = '1';

    protected ?string $heading = 'Age Demographics';

    protected function getType(): string
    {
        return 'doughnut';
    }

    /** @return array<string, mixed> */
    protected function getData(): array
    {
        $counts = Member::query()->selectRaw('membership_category, count(*) as total')->groupBy('membership_category')->pluck('total', 'membership_category');
        $categories = [MembershipCategory::Junior, MembershipCategory::Youth, MembershipCategory::Kaya];

        return ['labels' => array_map(fn (MembershipCategory $category): string => $category->label(), $categories), 'datasets' => [[
            'data' => array_map(fn (MembershipCategory $category): int => (int) ($counts[$category->value] ?? 0), $categories),
            'backgroundColor' => ['#FBC02D', '#4CAF50', '#0277BD'],
        ]]];
    }
}
