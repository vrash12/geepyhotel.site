<?php
// app/Notifications/PostCheckoutFeedbackRequest.php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostCheckoutFeedbackRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reservation $reservation) {}

    public function via($notifiable): array
    {
        return ['mail', 'database']; // remove 'database' if you don't use in-app notifications
    }

    public function toMail($notifiable): MailMessage
    {
        $date = optional($this->reservation->check_out)
            ? \Illuminate\Support\Carbon::parse($this->reservation->check_out)->timezone('Asia/Manila')->toFormattedDateString()
            : 'recently';

        $url = route('guest.reservations.feedback.create', $this->reservation);

        return (new MailMessage)
            ->subject('How was your stay? We’d love your feedback')
            ->greeting('Thanks for staying with us!')
            ->line("You checked out on {$date}.")
            ->line('Could you spare a minute to rate your stay?')
            ->action('Leave feedback', $url)
            ->line('Your feedback helps us improve. Thank you!');
    }

    public function toArray($notifiable): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'room'           => $this->reservation->room?->number,
            'check_out'      => $this->reservation->check_out,
        ];
    }
}
