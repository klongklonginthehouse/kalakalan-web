<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimDeclined extends Notification implements ShouldQueue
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
            ->subject('Your request for "' . $this->listing->title . '" was declined')
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line('The poster declined your request for **' . $this->listing->title . '**.')
            ->line('The item is available again for others to claim.')
            ->action('Browse Other Items', route('listings.index'))
            ->line('There\'s usually more nearby — keep looking!');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'claim_declined',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
        ];
    }
}