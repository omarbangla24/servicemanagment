<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationReminderNotification extends Notification implements ShouldQueue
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
        $end = $reservation->end_time;
        $customerName = $reservation->name ?: 'Customer';

        $serviceLines = [];

        if ($reservation->service) {
            $serviceLines[] = $reservation->service->name;
        }

        foreach ($reservation->services ?? [] as $srv) {
            $line = $srv->name;
            $selected = [];
            if (! empty($srv->pivot->selected_options)) {
                $decoded = json_decode($srv->pivot->selected_options, true) ?: [];
                foreach ($decoded as $opt) {
                    if (! empty($opt['option_name']) && ! empty($opt['option_value'])) {
                        $selected[] = $opt['option_name'] . ': ' . $opt['option_value'];
                    }
                }
            }
            if ($selected) {
                $line .= ' (' . implode(', ', $selected) . ')';
            }
            $serviceLines[] = $line;
        }

        $serviceSummary = $serviceLines ? implode(' | ', array_unique($serviceLines)) : $serviceName;

        return (new MailMessage)
            ->subject('Reservation Reminder')
            ->greeting('Hello ' . $customerName)
            ->line('This is a reminder for your upcoming reservation in 24 hours.')
            ->line('Services: ' . $serviceSummary)
            ->line('Date: ' . $date)
            ->line('Time: ' . $start . ' - ' . $end)
            ->line('We look forward to serving you.');
    }
}
