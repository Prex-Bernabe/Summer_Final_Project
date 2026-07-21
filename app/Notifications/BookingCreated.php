<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCreated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Booking $booking)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your booking has been received — ' . $this->booking->booking_number)
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line('Thanks for booking with Subo Hotel! Here are your reservation details:')
            ->line('Booking reference: ' . $this->booking->booking_number)
            ->line('Room type: ' . $this->booking->room_type)
            ->line('Check-in: ' . $this->booking->check_in->toFormattedDateString())
            ->line('Check-out: ' . $this->booking->check_out->toFormattedDateString())
            ->line('Guests: ' . $this->booking->guests)
            ->line('Status: ' . ucfirst($this->booking->status))
            ->action('View Booking', url('/api/bookings/' . $this->booking->id))
            ->line('We look forward to hosting you!');
    }

    /**
     * Get the array representation of the notification (stored in the
     * `notifications` table and retrievable via GET /api/notifications).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'room_type' => $this->booking->room_type,
            'check_in' => $this->booking->check_in->toDateString(),
            'check_out' => $this->booking->check_out->toDateString(),
            'status' => $this->booking->status,
            'message' => "Your booking {$this->booking->booking_number} has been received.",
        ];
    }
}
