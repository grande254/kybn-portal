<?php

use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
use App\Enums\RegistrationSource;
use App\Livewire\Registration\IndividualWizard;
use App\Models\County;
use App\Models\Interest;
use App\Models\Member;
use App\Notifications\MemberRegisteredNotification;
use App\Notifications\NewRegistrationAdminAlert;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use RyanChandler\LaravelCloudflareTurnstile\Facades\Turnstile;

uses(RefreshDatabase::class);

/**
 * @param  mixed  $component
 * @param  array<string, mixed>  $data
 * @return mixed
 */
function fillForm($component, array $data)
{
    foreach ($data as $key => $value) {
        $component->set('form.'.$key, $value);
    }

    return $component;
}

beforeEach(function () {
    Notification::fake();
    RateLimiter::clear('registration:127.0.0.1');
    Turnstile::fake();
    $county = County::create(['name' => 'Nairobi']);
    Interest::create(['name' => 'Conservation', 'slug' => 'conservation']);
    $this->validData = [
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254712345678',
        'date_of_birth' => now()->subYears(25)->toDateString(),
        'county_id' => $county->id,
        'gender' => 'female',
        'affiliation_type' => 'none',
        'education_level' => 'undergraduate',
        'biodiversity_experience' => 'beginner',
        'preferred_communication' => 'whatsapp',
        'referral_source' => 'friend',
        'motivation' => 'I want to support local conservation.',
        'background' => 'I volunteer in my community.',
        'volunteer_areas' => ['Conservation'],
        'platforms_used' => ['WhatsApp', 'Instagram'],
        'consent_given' => true,
        'turnstile' => 'test-token',
    ];
});

it('can render the registration page', function () {
    $this->get('/register')->assertOk()->assertSeeLivewire(IndividualWizard::class);
});

it('submits valid individual data', function () {
    fillForm(Livewire::test(IndividualWizard::class), $this->validData)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect('/register/success');

    $member = Member::where('email', 'jane@example.com')->sole();

    expect($member->education_level)->toBe('undergraduate')
        ->and($member->biodiversity_experience)->toBe('beginner')
        ->and($member->preferred_communication)->toBe('whatsapp')
        ->and($member->referral_source)->toBe('friend')
        ->and($member->motivation)->toBe('I want to support local conservation.')
        ->and($member->background)->toBe('I volunteer in my community.')
        ->and($member->volunteer_areas)->toBe(['Conservation'])
        ->and($member->platforms_used)->toBe(['WhatsApp', 'Instagram']);
});

it('rejects submission without consent', function () {
    fillForm(Livewire::test(IndividualWizard::class),
        array_merge($this->validData, ['consent_given' => false]))
        ->call('submit')
        ->assertHasErrors('form.consent_given');

    expect(Member::count())->toBe(0);
});

it('rejects a date of birth under 12 years ago', function () {
    fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, [
        'date_of_birth' => now()->subYears(11)->toDateString(),
    ]))
        ->call('submit')
        ->assertHasErrors('form.date_of_birth');

    expect(Member::count())->toBe(0);
});

it('rejects a junior without guardian fields', function () {
    fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, [
        'date_of_birth' => now()->subYears(15)->toDateString(),
    ]))
        ->call('submit')
        ->assertHasErrors(['form.guardian_name', 'form.guardian_phone', 'form.guardian_consent']);

    expect(Member::count())->toBe(0);
});

it('saves a junior with guardian fields', function () {
    fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, [
        'date_of_birth' => now()->subYears(15)->toDateString(),
        'guardian_name' => 'John Doe',
        'guardian_phone' => '+254712345679',
        'guardian_consent' => true,
    ]))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect('/register/success');

    expect(Member::first()->membership_category)->toBe(MembershipCategory::Junior);
});

it('rejects a duplicate email', function () {
    Member::create([
        'name' => 'Existing Member',
        'email' => $this->validData['email'],
        'date_of_birth' => $this->validData['date_of_birth'],
        'gender' => 'female',
        'affiliation_type' => 'none',
        'county_id' => $this->validData['county_id'],
        'consent_given' => true,
    ]);

    fillForm(Livewire::test(IndividualWizard::class), $this->validData)
        ->call('submit')
        ->assertHasErrors('form.email');
});

it('rate limits repeated registration posts', function () {
    $snapshot = json_encode(Livewire::test(IndividualWizard::class)->snapshot);
    $payload = fn () => ['components' => [[
        'snapshot' => $snapshot,
        'updates' => [],
        'calls' => [['method' => 'submit', 'params' => []]],
    ]]];

    foreach (range(1, 5) as $attempt) {
        $this->withHeader('X-Livewire', true)->postJson('/livewire/update', $payload())->assertOk();
    }

    $this->withHeader('X-Livewire', true)
        ->postJson('/livewire/update', $payload())
        ->assertStatus(429);
});

it('completes all wizard steps and persists category interests and consent audit', function () {
    $interest = Interest::firstOrFail();
    $component = fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, [
        'interests' => [$interest->id],
        'biodiversity_experience' => 'beginner',
        'volunteer_areas' => ['Conservation'],
    ]));

    $component->call('next')->assertHasNoErrors()->assertSet('step', 2)
        ->call('next')->assertHasNoErrors()->assertSet('step', 3)
        ->call('submit')->assertHasNoErrors()->assertRedirect('/register/success');

    $member = Member::sole();
    expect($member->membership_category)->toBe(MembershipCategory::Youth)
        ->and($member->status)->toBe(MemberStatus::Pending)
        ->and($member->source)->toBe(RegistrationSource::PublicRegistration)
        ->and($member->consented_at)->not->toBeNull()
        ->and($member->privacy_version)->toBe('v1')
        ->and($member->volunteer_areas)->toBe(['Conservation'])
        ->and($member->biodiversity_experience)->toBe('beginner')
        ->and($member->interests()->sole()->id)->toBe($interest->id)
        ->and($member->activities()->sole()->event)->toBe('member.registered');
    Notification::assertSentTo($member, MemberRegisteredNotification::class);
    Notification::assertSentOnDemand(NewRegistrationAdminAlert::class);
});

it('rejects an invalid or future birth date without crashing', function (string $date) {
    fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, ['date_of_birth' => $date]))
        ->call('submit')->assertHasErrors('form.date_of_birth');
    expect(Member::count())->toBe(0);
})->with(['not-a-date', '2099-01-01', '2000-02-31']);

it('rejects a failed captcha without persisting a registration', function () {
    $this->app['env'] = 'production';
    Turnstile::fake()->fail();
    fillForm(Livewire::test(IndividualWizard::class), $this->validData)
        ->call('submit')->assertHasErrors('form.turnstile');
    expect(Member::count())->toBe(0);
    Notification::assertNothingSent();
});

it('uses the correct category at each age boundary', function (int $age, MembershipCategory $category) {
    $this->travelTo(Carbon::parse('2026-12-01 12:00:00'));
    fillForm(Livewire::test(IndividualWizard::class), array_merge($this->validData, [
        'date_of_birth' => now()->subYears($age)->toDateString(),
        'guardian_name' => 'Guardian',
        'guardian_phone' => '+254712345679',
        'guardian_consent' => true,
    ]))->call('submit')->assertHasNoErrors()->assertRedirect('/register/success');
    expect(Member::sole()->membership_category)->toBe($category);
})->with([
    '12' => [12, MembershipCategory::Junior],
    '17' => [17, MembershipCategory::Junior],
    '18' => [18, MembershipCategory::Youth],
    '35' => [35, MembershipCategory::Youth],
    '36' => [36, MembershipCategory::Kaya],
]);
