<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StaffBookingAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Booking $booking,
        public string $event,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_code' => $this->booking->code,
            'event' => $this->event,
            'message' => $this->message,
            'url' => route('staff.reservation.show', ['booking' => $this->booking->code]),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('TendaKu — Aktivitas reservasi '.$this->booking->code)
            ->greeting('Halo '.$notifiable->name.'!')
            ->line($this->message)
            ->line('Kode booking: '.$this->booking->code)
            ->action('Buka Reservasi', route('staff.reservation.show', ['booking' => $this->booking->code]));
    }
}
