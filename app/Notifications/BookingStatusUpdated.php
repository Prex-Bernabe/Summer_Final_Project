<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BookingStatusUpdated extends Notification
{
    protected $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'status' => $this->booking->status,
            'reason' => $this->booking->reason,
            'message' => $this->booking->status === 'confirmed'
                ? 'Your booking was approved'
                : 'Your booking was rejected',
        ];
    }
}