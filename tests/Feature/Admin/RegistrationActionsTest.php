<?php

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Filament\Resources\MemberResource\Pages\ListMembers;
use App\Filament\Resources\OrganizationResource\Pages\ListOrganizations;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

dataset('registration resources', [
    'members' => [Member::class, ListMembers::class, 'member'],
    'organizations' => [Organization::class, ListOrganizations::class, 'organization'],
]);

it('approves a registration through its table action and records the actor', function (string $model, string $page, string $eventPrefix) {
    $coordinator = User::factory()->role(UserRole::Coordinator)->withTwoFactor()->create();
    $record = $model::query()->create(['name' => 'Pending registration', 'email' => 'pending@example.com']);
    $this->actingAs($coordinator);

    Livewire::test($page)
        ->callAction(TestAction::make('approve')->table($record))
        ->assertHasNoErrors();

    expect($record->fresh()->status)->toBe(MemberStatus::Approved);
    $this->assertDatabaseHas('activity_log', [
        'subject_type' => $model,
        'subject_id' => $record->id,
        'event' => $eventPrefix.'.approved',
        'causer_id' => $coordinator->id,
    ]);
})->with('registration resources');

it('rejects a registration through its table action and records the reason', function (string $model, string $page, string $eventPrefix) {
    $coordinator = User::factory()->role(UserRole::Coordinator)->withTwoFactor()->create();
    $record = $model::query()->create(['name' => 'Pending registration', 'email' => 'pending@example.com']);
    $this->actingAs($coordinator);

    Livewire::test($page)
        ->callAction(TestAction::make('reject')->table($record), ['rejection_reason' => 'Incomplete application'])
        ->assertHasNoErrors();

    expect($record->fresh()->status)->toBe(MemberStatus::Rejected)
        ->and($record->fresh()->rejection_reason)->toBe('Incomplete application');
    $activity = $record->activities()->sole();
    expect($activity->event)->toBe($eventPrefix.'.rejected')
        ->and($activity->properties['reason'])->toBe('Incomplete application')
        ->and($activity->causer_id)->toBe($coordinator->id);
})->with('registration resources');

it('bulk approves only selected registrations and logs each approval', function (string $model, string $page, string $eventPrefix) {
    $coordinator = User::factory()->role(UserRole::Coordinator)->withTwoFactor()->create();
    $first = $model::query()->create(['name' => 'First registration', 'email' => 'first@example.com']);
    $second = $model::query()->create(['name' => 'Second registration', 'email' => 'second@example.com']);
    $unselected = $model::query()->create(['name' => 'Unselected registration', 'email' => 'unselected@example.com']);
    $this->actingAs($coordinator);

    Livewire::test($page)
        ->selectTableRecords([$first->id, $second->id])
        ->callAction(TestAction::make('approve_selected')->table()->bulk())
        ->assertHasNoErrors();

    foreach ([$first, $second] as $record) {
        expect($record->fresh()->status)->toBe(MemberStatus::Approved);
        $this->assertDatabaseHas('activity_log', [
            'subject_type' => $model,
            'subject_id' => $record->id,
            'event' => $eventPrefix.'.approved',
            'causer_id' => $coordinator->id,
        ]);
    }
    expect($unselected->fresh()->status)->toBe(MemberStatus::Pending)
        ->and($unselected->activities()->exists())->toBeFalse();
})->with('registration resources');

it('excludes records denied by the policy from bulk approval', function (string $model, string $page, string $eventPrefix) {
    $coordinator = User::factory()->role(UserRole::Coordinator)->withTwoFactor()->create();
    $allowed = $model::query()->create(['name' => 'Allowed registration', 'email' => 'allowed@example.com']);
    $denied = $model::query()->create(['name' => 'Denied registration', 'email' => 'denied@example.com']);
    Gate::before(function (User $user, string $ability, array $arguments) use ($denied): ?bool {
        if ($ability === 'approve' && ($arguments[0] ?? null) instanceof $denied && $arguments[0]->is($denied)) {
            return false;
        }

        return null;
    });
    $this->actingAs($coordinator);

    Livewire::test($page)
        ->selectTableRecords([$allowed->id, $denied->id])
        ->callAction(TestAction::make('approve_selected')->table()->bulk())
        ->assertHasNoErrors();

    expect($allowed->fresh()->status)->toBe(MemberStatus::Approved)
        ->and($denied->fresh()->status)->toBe(MemberStatus::Pending)
        ->and($denied->activities()->exists())->toBeFalse();
})->with('registration resources');
