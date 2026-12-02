<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Enums\BiodiversityExperience;
use App\Enums\Gender;
use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
use App\Filament\Resources\MemberResource\Pages\EditMember;
use App\Filament\Resources\MemberResource\Pages\ListMembers;
use App\Filament\Resources\MemberResource\Pages\ViewMember;
use App\Models\County;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email', 'phone', 'gender'];
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identity')->schema([
                TextInput::make('name')->label('Full name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                DatePicker::make('date_of_birth')->disabled(),
                Select::make('county_id')->relationship('county', 'name')->disabled(),
                TextInput::make('gender')->disabled(),
            ]),
            Section::make('Registration')->schema([
                TextInput::make('affiliation_type')->disabled(),
                TextInput::make('affiliation_name')->disabled(),
                TextInput::make('membership_category')->disabled(),
                TextInput::make('status')->disabled(),
                TextInput::make('source')->disabled(),
                TextInput::make('whatsapp_opt_in')
                    ->label('WhatsApp opt-in')
                    ->formatStateUsing(fn ($state): string => $state ? 'Yes' : 'No')
                    ->disabled(),
            ]),
            Section::make('Additional Survey Data')->schema([
                TextInput::make('education_level')->disabled(),
                TextInput::make('biodiversity_experience')->disabled(),
                TextInput::make('preferred_communication')->disabled(),
                TextInput::make('referral_source')->disabled(),
                Textarea::make('motivation')->rows(4)->disabled(),
                Textarea::make('background')->rows(4)->disabled(),
                Textarea::make('volunteer_areas')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode(', ', $state) : (string) ($state ?? ''))
                    ->disabled(),
                Textarea::make('platforms_used')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode(', ', $state) : (string) ($state ?? ''))
                    ->disabled(),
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
            Section::make('Identity')->schema([
                TextEntry::make('name')->label('Full name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('date_of_birth')->date('d M Y'),
                TextEntry::make('county.name')->label('County'),
                TextEntry::make('gender'),
            ]),
            Section::make('Registration')->schema([
                TextEntry::make('affiliation_type'),
                TextEntry::make('affiliation_name'),
                TextEntry::make('membership_category')->badge(),
                TextEntry::make('status')->badge(),
                TextEntry::make('source'),
                TextEntry::make('whatsapp_opt_in')->label('WhatsApp opt-in'),
                TextEntry::make('consent_given')->label('Consent given'),
                TextEntry::make('admin_notes')->label('Admin notes'),
                TextEntry::make('rejection_reason'),
            ]),
            Section::make('Additional Survey Data')->schema([
                TextEntry::make('education_level'),
                TextEntry::make('biodiversity_experience'),
                TextEntry::make('preferred_communication'),
                TextEntry::make('referral_source'),
                TextEntry::make('motivation')->columnSpanFull(),
                TextEntry::make('background')->columnSpanFull(),
                TextEntry::make('volunteer_areas')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode(', ', $state) : (string) ($state ?? '')),
                TextEntry::make('platforms_used')
                    ->formatStateUsing(fn ($state): string => is_array($state) ? implode(', ', $state) : (string) ($state ?? '')),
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
                TextColumn::make('ulid')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->label('Full name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gender')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('county.name')
                    ->label('County')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy(
                        County::select('name')->whereColumn('counties.id', 'members.county_id'),
                        $direction,
                    )),
                TextColumn::make('membership_category')
                    ->badge()
                    ->color(fn (?MembershipCategory $state): ?string => $state?->color()),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?MemberStatus $state): ?string => $state?->color()),
                TextColumn::make('created_at')
                    ->date('d M Y')
                    ->sortable(),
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
                SelectFilter::make('gender')->options(collect(Gender::cases())->mapWithKeys(fn (Gender $gender): array => [$gender->value => $gender->label()])->all()),
                SelectFilter::make('membership_category')
                    ->options(collect(MembershipCategory::cases())->mapWithKeys(
                        fn (MembershipCategory $category): array => [$category->value => $category->label()],
                    )->all()),
                SelectFilter::make('education_level')
                    ->options([
                        'primary' => 'Primary',
                        'secondary' => 'Secondary',
                        'certificate' => 'Certificate',
                        'diploma' => 'Diploma',
                        'undergraduate' => 'Undergraduate',
                        'postgraduate' => 'Postgraduate',
                        'other' => 'Other',
                    ]),
                SelectFilter::make('biodiversity_experience')
                    ->options(collect(BiodiversityExperience::cases())->mapWithKeys(
                        fn (BiodiversityExperience $experience): array => [$experience->value => $experience->label()],
                    )->all()),
                Filter::make('created_at')
                    ->label('Registered between')
                    ->form([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $value): Builder => $q->whereDate('created_at', '>=', $value))
                        ->when($data['until'] ?? null, fn (Builder $q, $value): Builder => $q->whereDate('created_at', '<=', $value))),
                TernaryFilter::make('whatsapp_opt_in')
                    ->label('WhatsApp opt-in')
                    ->trueLabel('Opted in')
                    ->falseLabel('Not opted in'),
            ])
            ->filtersFormColumns(2)
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->hidden(fn (Member $record): bool => $record->status === MemberStatus::Approved)
                    ->action(fn (Member $record): null => $record->approve(auth()->id())),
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
                    ->hidden(fn (Member $record): bool => $record->status === MemberStatus::Rejected)
                    ->action(fn (Member $record, array $data): null => $record->reject($data['rejection_reason'], auth()->id())),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->label('Export to XLSX')
                    ->exports([
                        ExcelExport::make('members')
                            ->fromTable()
                            ->withFilename('members-'.now()->format('Y-m-d').'.xlsx'),
                    ]),
            ])
            ->bulkActions([
                BulkAction::make('approve_selected')
                    ->label('Approve Selected')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorizeIndividualRecords('approve')
                    ->action(function (Collection $records): void {
                        foreach ($records as $record) {
                            if (! $record instanceof Member) {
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
            'index' => ListMembers::route('/'),
            'view' => ViewMember::route('/{record}'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }
}
