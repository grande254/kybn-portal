<?php

declare(strict_types=1);

namespace App\Livewire\Registration;

use App\Enums\RegistrationSource;
use App\Livewire\Forms\OrganizationRegistrationForm;
use App\Models\Organization;
use App\Notifications\NewRegistrationAdminAlert;
use App\Notifications\OrganizationRegisteredNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.public')]
class OrganizationForm extends Component
{
    use WithFileUploads;

    public OrganizationRegistrationForm $form;

    public function submit(): void
    {
        $key = 'registration:'.request()->ip();
        abort_if(RateLimiter::tooManyAttempts($key, 5), 429);
        RateLimiter::hit($key, 60);
        $data = $this->form->validate();
        $path = null;

        try {
            $path = $data['certificate']?->store('organization-certificates', 'private');
            $organization = DB::transaction(function () use ($data, $path): Organization {
                $organization = Organization::create([
                    'name' => $data['name'],
                    'year_established' => $data['year_established'],
                    'active_member_count' => $data['active_member_count'],
                    'focal_person_name' => $data['focal_person_name'],
                    'email' => $data['focal_person_email'],
                    'phone' => $data['focal_person_phone'],
                    'areas_of_activity' => $data['areas_of_activity'],
                    'certificate_path' => $path,
                    'source' => RegistrationSource::PublicRegistration,
                ]);
                $organization->forceFill([
                    'consent_given' => true,
                    'consented_at' => now(),
                    'privacy_version' => config('kybn.privacy_version'),
                ])->save();
                $organization->activities()->create(['event' => 'organization.registered']);

                return $organization;
            });
        } catch (Throwable $exception) {
            if (is_string($path)) {
                Storage::disk('private')->delete($path);
            }
            report($exception);
            $this->addError('registration', 'Registration could not be completed. Please try again.');

            return;
        }

        try {
            $organization->notify(new OrganizationRegisteredNotification($organization));
            Notification::route('mail', config('kybn.admin_address'))
                ->notify(new NewRegistrationAdminAlert($organization));
        } catch (Throwable $exception) {
            report($exception);
        }

        $this->redirectRoute('registration.success');
    }

    public function render(): View
    {
        return view('livewire.registration.organization-form');
    }
}
