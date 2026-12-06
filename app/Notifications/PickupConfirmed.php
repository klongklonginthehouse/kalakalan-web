<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PickupConfirmed extends Notification implements ShouldQueue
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
            ->subject('Pickup confirmed for "'.$this->listing->title.'"')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('The person claiming **'.$this->listing->title.'** has confirmed they picked it up.')
            ->line('You can now log it for waste-diversion reporting.')
            ->action('Mark as picked up', route('listings.index'))
            ->line('Thanks for keeping it out of the landfill! 🌱');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'pickup_confirmed',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
        ];
    }
}
