<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Member;
use App\Models\Organization;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRegistrationAdminAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Member|Organization $registration)
    {
        //
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isMember = $this->registration instanceof Member;

        return (new MailMessage)
            ->subject('New KYBN registration')
            ->line('A new '.($isMember ? 'member' : 'organization').' registration is awaiting review.')
            ->line('Reference: '.$this->registration->ulid);
    }
}
