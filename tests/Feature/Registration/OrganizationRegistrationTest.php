<?php

use App\Enums\RegistrationSource;
use App\Livewire\Registration\OrganizationForm;
use App\Models\Organization;
use App\Notifications\OrganizationRegisteredNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RyanChandler\LaravelCloudflareTurnstile\Facades\Turnstile;

uses(RefreshDatabase::class);

/**
 * @param  mixed  $component
 * @param  array<string, mixed>  $data
 * @return mixed
 */
function fillOrgForm($component, array $data)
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
    Storage::fake('private');
    $this->validData = [
        'name' => 'Green Future Kenya',
        'year_established' => 2015,
        'active_member_count' => 30,
        'focal_person_name' => 'Mary Wanjiku',
        'focal_person_email' => 'mary@example.com',
        'focal_person_phone' => '+254712345678',
        'areas_of_activity' => ['Conservation'],
        'certificate' => UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf'),
        'consent_given' => true,
        'turnstile' => 'test-token',
    ];
});

it('submits valid organization data and stores the certificate privately', function () {
    fillOrgForm(Livewire::test(OrganizationForm::class), $this->validData)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect('/register/success');

    $organization = Organization::first();
    expect($organization)->not->toBeNull();
    Storage::disk('private')->assertExists($organization->certificate_path);
});

it('fails without consent', function () {
    fillOrgForm(Livewire::test(OrganizationForm::class),
        array_merge($this->validData, ['consent_given' => false]))
        ->call('submit')
        ->assertHasErrors('form.consent_given');

    expect(Organization::count())->toBe(0);
});

it('renders the organization page privacy notice and success page', function () {
    $this->get('/register/organization')->assertOk()->assertSeeLivewire(OrganizationForm::class);
    $this->get('/privacy')->assertOk()->assertSee('KYBN Privacy Notice');
    $this->get('/register/success')->assertOk()->assertSee('Thank you');
});

it('registers without an optional certificate and persists consent and notifications', function () {
    fillOrgForm(Livewire::test(OrganizationForm::class), array_merge($this->validData, ['certificate' => null]))
        ->call('submit')->assertHasNoErrors()->assertRedirect('/register/success');
    $organization = Organization::sole();
    expect($organization->certificate_path)->toBeNull()
        ->and($organization->consent_given)->toBeTrue()
        ->and($organization->consented_at)->not->toBeNull()
        ->and($organization->privacy_version)->toBe('v1')
        ->and($organization->source)->toBe(RegistrationSource::PublicRegistration)
        ->and($organization->activities()->sole()->event)->toBe('organization.registered');
    Notification::assertSentTo($organization, OrganizationRegisteredNotification::class);
});

it('rejects unsafe or oversized certificates', function (string $filename, int $size, string $mime) {
    fillOrgForm(Livewire::test(OrganizationForm::class), array_merge($this->validData, [
        'certificate' => UploadedFile::fake()->create($filename, $size, $mime),
    ]))->call('submit')->assertHasErrors('form.certificate');
    expect(Organization::count())->toBe(0);
    Storage::disk('private')->assertDirectoryEmpty('organization-certificates');
})->with([
    'executable' => ['malware.php', 10, 'application/x-php'],
    'oversized' => ['large.pdf', 5121, 'application/pdf'],
]);

it('rejects failed captcha before saving the certificate', function () {
    $this->app['env'] = 'production';
    Turnstile::fake()->fail();
    fillOrgForm(Livewire::test(OrganizationForm::class), $this->validData)
        ->call('submit')->assertHasErrors('form.turnstile');
    expect(Organization::count())->toBe(0);
    Storage::disk('private')->assertDirectoryEmpty('organization-certificates');
});
