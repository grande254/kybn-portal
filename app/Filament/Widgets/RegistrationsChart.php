<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Member;
use App\Models\Organization;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RegistrationsChart extends ChartWidget
{
    protected static string $chartId = 'registrations-area-chart';

    protected int|string|array $columnSpan = '2';

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Registrations (last 30 days)';

    protected function getType(): string
    {
        return 'area';
    }

    /** @return array<string, mixed> */
    protected function getData(): array
    {
        $start = now()->subDays(29)->startOfDay();
        $days = collect(range(0, 29))
            ->map(fn (int $offset): string => $start->copy()->addDays($offset)->toDateString());

        $members = Member::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $organizations = Organization::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return [
            'labels' => $days->map(fn (string $day): string => Carbon::parse($day)->format('d M'))->all(),
            'datasets' => [
                [
                    'label' => 'Members',
                    'data' => $days->map(fn (string $day): int => (int) $members->get($day, 0))->all(),
                    'borderColor' => '#4CAF50',
                    'backgroundColor' => 'rgba(76, 175, 80, 0.16)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Organizations',
                    'data' => $days->map(fn (string $day): int => (int) $organizations->get($day, 0))->all(),
                    'borderColor' => '#0277BD',
                    'backgroundColor' => 'rgba(2, 119, 189, 0.14)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
        ];
    }
}
