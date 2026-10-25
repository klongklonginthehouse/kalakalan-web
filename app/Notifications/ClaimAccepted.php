<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimAccepted extends Notification implements ShouldQueue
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
            ->subject('Your request for "' . $this->listing->title . '" was accepted')
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line('Great news! The poster accepted your request for **' . $this->listing->title . '**.')
            ->line('You can now coordinate the pickup. The poster\'s contact details:')
            ->line('**' . ($this->listing->contact ?? 'Not provided') . '**')
            ->action('View Listing', route('listings.index'))
            ->line('Please meet in a public, well-lit place during daytime.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'claim_accepted',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
            'poster_contact' => $this->listing->contact,
        ];
    }
}