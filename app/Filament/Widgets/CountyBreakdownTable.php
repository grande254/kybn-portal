<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\County;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class CountyBreakdownTable extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->heading('Top 10 Counties by Reach')
            ->query(County::query()->select('counties.*')
                ->selectRaw('(SELECT COUNT(*) FROM members WHERE members.county_id = counties.id AND members.deleted_at IS NULL) as members_total')
                ->selectRaw('(SELECT COUNT(*) FROM organizations WHERE organizations.county_id = counties.id AND organizations.deleted_at IS NULL) as organizations_total')
                ->selectRaw('((SELECT COUNT(*) FROM members WHERE members.county_id = counties.id AND members.deleted_at IS NULL) + (SELECT COUNT(*) FROM organizations WHERE organizations.county_id = counties.id AND organizations.deleted_at IS NULL)) as total')
                ->orderByDesc('total')->limit(10))
            ->columns([
                TextColumn::make('name')->label('County')->sortable(),
                TextColumn::make('members_total')->label('Total Members')->numeric()->sortable(),
                TextColumn::make('organizations_total')->label('Total Organizations')->numeric()->sortable(),
            ])->defaultSort('total', 'desc')->paginated(false);
    }
}
