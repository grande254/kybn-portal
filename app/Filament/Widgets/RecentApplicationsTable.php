<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
use App\Filament\Resources\MemberResource;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentApplicationsTable extends BaseWidget
{
    protected int|string|array $columnSpan = '2';

    public function table(Table $table): Table
    {
        return $table->heading('Recent Applications')
            ->query(Member::query()->with('county')->latest()->limit(5))
            ->columns([
                TextColumn::make('name')->description(fn (Member $record): string => $record->email)->searchable(),
                TextColumn::make('county.name')->label('County'),
                TextColumn::make('membership_category')->badge()->color(fn (?MembershipCategory $state): ?string => $state?->color()),
                TextColumn::make('status')->badge()->color(fn (?MemberStatus $state): ?string => $state?->color()),
                TextColumn::make('created_at')->since(),
            ])->headerActions([
                Action::make('view_all_members')->label('View All Members')->url(MemberResource::getUrl('index'))->color('primary'),
            ])->paginated(false);
    }
}
