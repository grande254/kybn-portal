<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\Gender;
use App\Models\Member;
use Filament\Widgets\ChartWidget;

class GenderBreakdownChart extends ChartWidget
{
    protected int|string|array $columnSpan = '1';

    protected ?string $heading = 'Gender Balance';

    protected function getType(): string
    {
        return 'doughnut';
    }

    /** @return array<string, mixed> */
    protected function getData(): array
    {
        $counts = Member::query()->selectRaw('gender, count(*) as total')->groupBy('gender')->pluck('total', 'gender');
        $genders = [Gender::Female, Gender::Male, Gender::Other, Gender::PreferNotToSay];

        return ['labels' => array_map(fn (Gender $gender): string => $gender === Gender::Other ? 'Non-binary' : $gender->label(), $genders), 'datasets' => [[
            'data' => array_map(fn (Gender $gender): int => (int) ($counts[$gender->value] ?? 0), $genders),
            'backgroundColor' => ['#E91E63', '#03A9F4', '#9C27B0', '#9E9E9E'],
        ]]];
    }
}
