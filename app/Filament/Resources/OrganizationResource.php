<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Enums\MemberStatus;
use App\Filament\Resources\OrganizationResource\Pages\EditOrganization;
use App\Filament\Resources\OrganizationResource\Pages\ListOrganizations;
use App\Filament\Resources\OrganizationResource\Pages\ViewOrganization;
use App\Models\County;
use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Organization')->schema([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                TextInput::make('registration_number')->disabled(),
                Select::make('county_id')->relationship('county', 'name')->disabled(),
                TextInput::make('year_established')->disabled(),
                TextInput::make('active_member_count')->disabled(),
                TextInput::make('focal_person_name')->disabled(),
                TextInput::make('status')->disabled(),
                TextInput::make('source')->disabled(),
            ]),
            Section::make('Administration')->schema([
                Textarea::make('admin_notes')->label('Admin notes')->rows(4),
                TextInput::make('rejection_reason')->disabled(),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Organization')->schema([
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('registration_number'),
                TextEntry::make('county.name')->label('County'),
                TextEntry::make('year_established'),
                TextEntry::make('active_member_count'),
                TextEntry::make('focal_person_name'),
                TextEntry::make('status')->badge(),
                TextEntry::make('source'),
                TextEntry::make('admin_notes')->label('Admin notes'),
                TextEntry::make('rejection_reason'),
            ]),
            Section::make('Activity log')->schema([
                RepeatableEntry::make('activities')
                    ->label('')
                    ->schema([
                        TextEntry::make('created_at')->dateTime('d M Y H:i'),
                        TextEntry::make('event'),
                        TextEntry::make('properties.status')->label('Status'),
                        TextEntry::make('properties.reason')->label('Reason'),
                    ])
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('county.name')->label('County')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?MemberStatus $state): ?string => $state?->color()),
                TextColumn::make('created_at')->date('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(MemberStatus::cases())->mapWithKeys(
                        fn (MemberStatus $status): array => [$status->value => $status->label()],
                    )->all())
                    ->default(MemberStatus::Pending->value),
                SelectFilter::make('county_id')
                    ->label('County')
                    ->options(fn (): array => County::orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->preload(),
            ])
            ->filtersFormColumns(2)
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->hidden(fn (Organization $record): bool => $record->status === MemberStatus::Approved)
                    ->action(fn (Organization $record): null => $record->approve(auth()->id())),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize('reject')
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Reason')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->modalSubmitActionLabel('Reject')
                    ->hidden(fn (Organization $record): bool => $record->status === MemberStatus::Rejected)
                    ->action(fn (Organization $record, array $data): null => $record->reject($data['rejection_reason'], auth()->id())),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->label('Export to XLSX')
                    ->exports([
                        ExcelExport::make('organizations')
                            ->fromTable()
                            ->withFilename('organizations-'.now()->format('Y-m-d').'.xlsx'),
                    ]),
            ])
            ->bulkActions([
                BulkAction::make('approve_selected')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorizeIndividualRecords('approve')
                    ->action(function (Collection $records): void {
                        foreach ($records as $record) {
                            if (! $record instanceof Organization) {
                                throw new \LogicException('Unexpected registration record type.');
                            }
                            $record->approve(auth()->id());
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /** @return array<string, mixed> */
    public static function getPages(): array
    {
        return [
            'index' => ListOrganizations::route('/'),
            'view' => ViewOrganization::route('/{record}'),
            'edit' => EditOrganization::route('/{record}/edit'),
        ];
    }
}
