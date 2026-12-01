<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Organization;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrganizationRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Organization $organization)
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
        $message = (new MailMessage)
            ->subject('Welcome to KYBN')
            ->greeting('Hello '.$this->organization->name)
            ->line('Thank you for registering your organization with KYBN.');

        $link = $this->communityLink();

        if ($link !== null) {
            $message->line('Join our WhatsApp / Telegram community: '.$link);
        }

        return $message->line('Your application is currently pending approval.');
    }

    private function communityLink(): ?string
    {
        $value = Setting::query()->where('key', 'whatsapp_community_link')->first()?->value;

        if (is_array($value)) {
            return $value['url'] ?? null;
        }

        return is_string($value) && $value !== '' ? $value : config('kybn.whatsapp_link');
    }
}
