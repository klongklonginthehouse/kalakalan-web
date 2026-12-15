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
        $buying = $this->listing->isForSale();

        return (new MailMessage)
            ->subject(($buying ? 'New purchase request for "' : 'New request for "').$this->listing->title.'"')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Someone '.($buying ? 'wants to buy' : 'is interested in').' your listing: **'.$this->listing->title.'**.')
            ->line($buying
                ? 'They have agreed to your listed price of '.$this->listing->priceLabel().' and proposed a pickup time.'
                : 'They\'ve proposed a pickup time and are waiting for your response.')
            ->action($buying ? 'View Purchase Request' : 'View Request', route('listings.index'))
            ->line('Your contact details stay hidden until you accept.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'claim_requested',
            'listing_id' => $this->listing->id,
            'listing_title' => $this->listing->title,
            'listing_type' => $this->listing->listing_type,
            'price' => $this->listing->price,
            'claimer_name' => $this->listing->claimer?->name ?? 'Someone',
        ];
    }
}
