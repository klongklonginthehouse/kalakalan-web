<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimRequested extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Listing $listing,
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New request for "' . $this->listing->title . '"')
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line('Someone is interested in your listing: **' . $this->listing->title . '**.')
            ->line('They\'ve proposed a pickup time and are waiting for your response.')
            ->action('View Request', route('listings.index'))
            ->line('Your contact details stay hidden until you accept.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'claim_requested',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
            'claimer_name' => $this->listing->claimer?->name ?? 'Someone',
        ];
    }
}