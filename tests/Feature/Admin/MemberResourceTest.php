<?php

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Filament\Resources\MemberResource;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

function adminUser(UserRole $role): User
{
    return User::factory()->role($role)->withTwoFactor()->create();
}

function pendingMember(): Member
{
    return Member::query()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'date_of_birth' => now()->subYears(25)->toDateString(),
        'status' => MemberStatus::Pending,
    ]);
}

it('shows the admin login and redirects guests to it', function () {
    $this->get('/admin/login')->assertOk();
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('allows an enrolled super admin to open the dashboard', function () {
    $this->actingAs(adminUser(UserRole::SuperAdmin))
        ->get('/admin')
        ->assertOk();
});

it('denies unauthorized users access to the admin panel and member list', function () {
    $viewer = adminUser(UserRole::Viewer);

    $this->actingAs($viewer)->get('/admin')->assertForbidden();
    $this->actingAs($viewer)->get('/admin/members')->assertForbidden();
});

it('allows a super admin to see the member list', function () {
    $member = pendingMember();
    $superAdmin = adminUser(UserRole::SuperAdmin);

    $this->actingAs($superAdmin)
        ->get(MemberResource::getUrl('index'))
        ->assertOk()
        ->assertSee($member->name);
});

it('lets a coordinator approve a pending member through the policy-backed action logic', function () {
    $coordinator = adminUser(UserRole::Coordinator);
    $member = pendingMember();

    Gate::forUser($coordinator)->authorize('approve', $member);
    $member->approve($coordinator->id);

    expect($member->fresh()->status)->toBe(MemberStatus::Approved)
        ->and($member->activities()->where('event', 'member.approved')->exists())->toBeTrue();
});

it('does not let a coordinator access the user resource', function () {
    $coordinator = adminUser(UserRole::Coordinator);

    expect(Gate::forUser($coordinator)->denies('viewAny', User::class))->toBeTrue();

    $this->actingAs($coordinator)->get('/admin/users')->assertNotFound();
});
