<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StaffEnRouteNotification extends Notification implements ShouldQueue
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
        $date = $reservation->booking_date;
        $start = $reservation->start_time;
        $staffName = $reservation->staff?->name ?? 'our staff';
        $customerName = $reservation->name ?: 'Customer';

        return (new MailMessage)
            ->subject('Your Staff is En Route')
            ->greeting('Hello ' . $customerName)
            ->line($staffName . ' is now en route for your reservation.')
            ->line('Service: ' . $serviceName)
            ->line('Date: ' . $date)
            ->line('Start Time: ' . $start)
            ->line('Please be ready at the scheduled time.');
    }
}
