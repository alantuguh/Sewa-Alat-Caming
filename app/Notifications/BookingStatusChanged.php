<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusChanged extends Notification implements ShouldQueue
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
            'url' => route('user.reservation.show', ['booking' => $this->booking->code]),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('TendaKu — '.$this->booking->code)
            ->greeting('Halo '.$notifiable->name.'!')
            ->line($this->message)
            ->line('Kode booking: '.$this->booking->code)
            ->line('Periode: '.$this->booking->start_date->translatedFormat('d M Y').' — '.$this->booking->end_date->translatedFormat('d M Y'))
            ->action('Lihat Reservasi', route('user.reservation.show', ['booking' => $this->booking->code]))
            ->line('Terima kasih telah mempercayai TendaKu.');
    }
}
