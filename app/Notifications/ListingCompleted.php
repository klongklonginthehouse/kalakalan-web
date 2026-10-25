<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingCompleted extends Notification implements ShouldQueue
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
            ->subject('"'. $this->listing->title . '" marked as picked up')
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line('Your listing **' . $this->listing->title . '** has been marked as picked up.')
            ->line('Thanks for keeping it out of the landfill! 🌱')
            ->action('View Listings', route('listings.index'))
            ->line('Total diverted: ' . $this->listing->quantityLabel());
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'listing_completed',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
            'quantity' => $this->listing->quantityLabel(),
        ];
    }
}