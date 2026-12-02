<?php

use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
use App\Enums\RegistrationSource;
use App\Models\County;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('imports valid rows, skips duplicates and logs county failures', function () {
    County::query()->create(['name' => 'Nairobi', 'slug' => 'nairobi']);

    $path = sys_get_temp_dir().'/kybn-google-form-'.Str::uuid().'.csv';

    File::put($path, implode(PHP_EOL, [
        'Name,Email Address,Phone,Date of Birth,County,Gender,Education Level,Biodiversity Experience,Preferred Communication,Referral Source,Motivation,Background,Volunteer Areas,Platforms Used',
        'Jane Doe,jane@example.com,+254712345678,1998-05-10,Nairobi County,female,undergraduate,beginner,whatsapp,friend,"Support conservation, restoration","Community volunteer","Conservation, Research","WhatsApp, Instagram"',
        'Duplicate Jane,jane@example.com,+254712345679,1999-05-10,Nairobi,female,,,,,,,,',
        'Invalid County,invalid@example.com,+254712345680,1997-05-10,Atlantis,female,,,,,,,,',
        '',
    ]));

    try {
        $this->artisan('kyb:import-google-form', ['file' => $path])
            ->expectsOutputToContain('Imported: 1')
            ->expectsOutputToContain('Skipped (duplicates): 1')
            ->expectsOutputToContain('Failed: 1')
            ->expectsOutputToContain("unmatched county 'Atlantis'")
            ->assertSuccessful();
    } finally {
        File::delete($path);
    }

    expect(Member::query()->count())->toBe(1);

    $member = Member::query()->firstOrFail();

    expect($member->name)->toBe('Jane Doe')
        ->and($member->status)->toBe(MemberStatus::Approved)
        ->and($member->source)->toBe(RegistrationSource::GoogleFormImport)
        ->and($member->membership_category)->toBe(MembershipCategory::Youth)
        ->and($member->education_level)->toBe('undergraduate')
        ->and($member->biodiversity_experience)->toBe('beginner')
        ->and($member->preferred_communication)->toBe('whatsapp')
        ->and($member->referral_source)->toBe('friend')
        ->and($member->motivation)->toBe('Support conservation, restoration')
        ->and($member->background)->toBe('Community volunteer')
        ->and($member->volunteer_areas)->toBe(['Conservation', 'Research'])
        ->and($member->platforms_used)->toBe(['WhatsApp', 'Instagram'])
        ->and($member->county->name)->toBe('Nairobi');
});
