<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Reservation $reservation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reservation = $this->reservation;
        $serviceName = $reservation->service?->name ?? 'your service';
        $customerName = $reservation->name ?: 'Customer';

        return (new MailMessage)
            ->subject('How was your service?')
            ->greeting('Hello ' . $customerName)
            ->line('Your reservation has been completed. We would love to hear your feedback.')
            ->line('Service: ' . $serviceName)
            ->action('Leave a Review', url('/'))
            ->line('Thank you for choosing us!');
    }
}
