<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Enums\AffiliationType;
use App\Enums\BiodiversityExperience;
use App\Enums\Gender;
use App\Enums\MembershipCategory;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Livewire\Attributes\Locked;
use Livewire\Form;
use RyanChandler\LaravelCloudflareTurnstile\Rules\Turnstile;

class IndividualRegistrationForm extends Form
{
    // Recomputed from DOB on the server; never accepted from the client.
    #[Locked]
    public ?string $membership_category = null;

    public string $full_name = '';

    public ?string $email = null;

    public ?string $phone = null;

    public ?string $date_of_birth = null;

    public ?int $county_id = null;

    public ?string $gender = null;

    public ?string $affiliation_type = null;

    public ?string $affiliation_name = null;

    /** @var array<int, int> */
    public array $interests = [];

    public ?string $biodiversity_experience = null;

    public ?string $education_level = null;

    public ?string $preferred_communication = null;

    public ?string $referral_source = null;

    public ?string $motivation = null;

    public ?string $background = null;

    /** @var array<int, string> */
    public array $volunteer_areas = [];

    /** @var array<int, string> */
    public array $platforms_used = [];

    public ?string $guardian_name = null;

    public ?string $guardian_phone = null;

    public bool $guardian_consent = false;

    public bool $consent_given = false;

    public bool $whatsapp_opt_in = false;

    public ?string $turnstile = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('members', 'email')],
            'phone' => ['nullable', 'regex:/^\+254[17]\d{8}$/'],
            'date_of_birth' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'before:today',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (Carbon::parse($value)->age < 12) {
                        $fail('The minimum age is 12.');
                    }
                },
            ],
            'county_id' => ['required', 'exists:counties,id'],
            'gender' => ['required', new Enum(Gender::class)],
            'affiliation_type' => ['required', new Enum(AffiliationType::class)],
            'affiliation_name' => ['required_unless:affiliation_type,none', 'nullable', 'string', 'max:255'],
            'guardian_name' => [Rule::requiredIf($this->calculateCategory() === MembershipCategory::Junior), 'nullable', 'string', 'max:255'],
            'guardian_phone' => [Rule::requiredIf($this->calculateCategory() === MembershipCategory::Junior), 'nullable', 'string', 'max:255'],
            'guardian_consent' => [Rule::when($this->calculateCategory() === MembershipCategory::Junior, ['accepted']), 'boolean'],
            'consent_given' => ['accepted'],
            'whatsapp_opt_in' => ['boolean'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['exists:interests,id'],
            'biodiversity_experience' => ['nullable', new Enum(BiodiversityExperience::class)],
            'education_level' => ['nullable', Rule::in(['primary', 'secondary', 'certificate', 'diploma', 'undergraduate', 'postgraduate', 'other'])],
            'preferred_communication' => ['nullable', Rule::in(['whatsapp', 'email', 'phone', 'sms', 'other'])],
            'referral_source' => ['nullable', Rule::in(['social_media', 'friend', 'university', 'event', 'organization', 'website', 'other'])],
            'motivation' => ['nullable', 'string', 'max:5000'],
            'background' => ['nullable', 'string', 'max:5000'],
            'volunteer_areas' => ['nullable', 'array', 'max:10'],
            'volunteer_areas.*' => ['string', Rule::in(['Conservation', 'Research', 'Advocacy', 'Education'])],
            'platforms_used' => ['nullable', 'array', 'max:10'],
            'platforms_used.*' => ['string', Rule::in(['WhatsApp', 'Facebook', 'Instagram', 'X', 'TikTok', 'LinkedIn', 'Email', 'Other'])],
            'turnstile' => app()->environment('production') ? ['required', new Turnstile] : ['nullable'],
        ];
    }

    /** @return array<string, mixed> */
    public function rulesForStep(int $step): array
    {
        $fields = match ($step) {
            1 => ['full_name', 'email', 'phone', 'date_of_birth', 'county_id', 'gender'],
            2 => ['affiliation_type', 'affiliation_name', 'interests', 'interests.*',
                'education_level', 'biodiversity_experience', 'volunteer_areas', 'volunteer_areas.*',
                'preferred_communication', 'platforms_used', 'platforms_used.*'],
            3 => ['guardian_name', 'guardian_phone', 'guardian_consent',
                'referral_source', 'motivation', 'background', 'consent_given', 'whatsapp_opt_in', 'turnstile'],
            default => [],
        };

        return Arr::only($this->rules(), $fields);
    }

    public function calculateCategory(): ?MembershipCategory
    {
        if (blank($this->date_of_birth)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('!Y-m-d', $this->date_of_birth);
            if ($date === null || $date->format('Y-m-d') !== $this->date_of_birth || $date->isFuture()) {
                return null;
            }

            return MembershipCategory::forDate($date);
        } catch (\Throwable) {
            return null;
        }
    }
}
