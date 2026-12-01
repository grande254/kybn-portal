<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;
use RyanChandler\LaravelCloudflareTurnstile\Rules\Turnstile;

class OrganizationRegistrationForm extends Form
{
    public ?string $name = null;

    public ?int $year_established = null;

    public ?int $active_member_count = null;

    public ?string $focal_person_name = null;

    public ?string $focal_person_email = null;

    public ?string $focal_person_phone = null;

    /** @var array<int, string> */
    public array $areas_of_activity = [];

    public ?TemporaryUploadedFile $certificate = null;

    public bool $consent_given = false;

    public ?string $turnstile = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('organizations', 'name')],
            'year_established' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'active_member_count' => ['required', 'integer', 'min:1'],
            'focal_person_name' => ['required', 'string', 'max:255'],
            'focal_person_email' => ['required', 'email', 'max:255'],
            'focal_person_phone' => ['required', 'regex:/^\+254[17]\d{8}$/'],
            'areas_of_activity' => ['required', 'array', 'min:1'],
            'areas_of_activity.*' => ['required', Rule::in(['Conservation', 'Research', 'Advocacy', 'Education'])],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:5120'],
            'consent_given' => ['accepted'],
            'turnstile' => app()->environment('production') ? ['required', new Turnstile] : ['nullable'],
        ];
    }
}
