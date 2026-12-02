<?php

declare(strict_types=1);

namespace App\Livewire\Registration;

use App\Enums\RegistrationSource;
use App\Livewire\Forms\IndividualRegistrationForm;
use App\Models\County;
use App\Models\Interest;
use App\Models\Member;
use App\Notifications\MemberRegisteredNotification;
use App\Notifications\NewRegistrationAdminAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

#[Layout('layouts.public')]
class IndividualWizard extends Component
{
    public IndividualRegistrationForm $form;

    #[Locked]
    public int $step = 1;

    public function updatedFormDateOfBirth(): void
    {
        $this->syncCategory();
    }

    private function syncCategory(): void
    {
        $this->form->membership_category = $this->form->calculateCategory()?->value;
    }

    public function next(): void
    {
        $this->syncCategory();
        $this->form->validate($this->form->rulesForStep($this->step));
        $this->step = min(3, $this->step + 1);
    }

    public function previous(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function submit(): void
    {
        $key = 'registration:'.request()->ip();
        abort_if(RateLimiter::tooManyAttempts($key, 5), 429);
        RateLimiter::hit($key, 60);
        $this->syncCategory();
        $data = $this->form->validate();

        try {
            $member = DB::transaction(function () use ($data): Member {
                $member = Member::create([
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'date_of_birth' => $data['date_of_birth'],
                    'gender' => $data['gender'],
                    'affiliation_type' => $data['affiliation_type'],
                    'affiliation_name' => $data['affiliation_name'] ?? null,
                    'county_id' => $data['county_id'],
                    'guardian_name' => $data['guardian_name'] ?? null,
                    'guardian_phone' => $data['guardian_phone'] ?? null,
                    'guardian_consent' => $data['guardian_consent'],
                    'consent_given' => true,
                    'whatsapp_opt_in' => $data['whatsapp_opt_in'],
                    'biodiversity_experience' => $data['biodiversity_experience'] ?? null,
                    'education_level' => $data['education_level'] ?? null,
                    'preferred_communication' => $data['preferred_communication'] ?? null,
                    'referral_source' => $data['referral_source'] ?? null,
                    'motivation' => $data['motivation'] ?? null,
                    'background' => $data['background'] ?? null,
                    'volunteer_areas' => $data['volunteer_areas'] ?? [],
                    'platforms_used' => $data['platforms_used'] ?? [],
                    'membership_category' => $this->form->calculateCategory(),
                    'source' => RegistrationSource::PublicRegistration,
                ]);
                $member->forceFill([
                    'consented_at' => now(),
                    'privacy_version' => config('kybn.privacy_version'),
                ])->save();
                $member->interests()->sync($data['interests'] ?? []);
                $member->activities()->create(['event' => 'member.registered']);

                return $member;
            });
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('registration', 'Registration could not be completed. Please try again.');

            return;
        }

        try {
            $member->notify(new MemberRegisteredNotification($member));
            Notification::route('mail', config('kybn.admin_address'))
                ->notify(new NewRegistrationAdminAlert($member));
        } catch (Throwable $exception) {
            report($exception);
        }

        $this->redirectRoute('registration.success');
    }

    public function render(): View
    {
        return view('livewire.registration.individual-wizard', [
            'counties' => County::orderBy('name')->get(),
            'interests' => Interest::orderBy('name')->get(),
        ]);
    }
}
