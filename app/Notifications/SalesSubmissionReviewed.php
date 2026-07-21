<?php

namespace App\Notifications;

use App\Models\SalesSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * SUBO HOTEL - sent to the guest as soon as an admin makes a decision
 * (accept/reject) on their booking application, so they can see the
 * outcome and read the admin's reason inside their notifications list.
 */
class SalesSubmissionReviewed extends Notification
{
    use Queueable;

    /**
     * @param  SalesSubmission  $submission  The reviewed booking application.
     */
    public function __construct(public SalesSubmission $submission)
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
        $wasAccepted = $this->submission->approval_status === 'accepted';

        $mail = (new MailMessage)
            ->subject(($wasAccepted ? 'Booking accepted' : 'Booking rejected') . ' — ' . $this->submission->reference_no)
            ->greeting('Hi ' . $notifiable->name . ',')
            ->line($wasAccepted
                ? 'Great news! Your booking application has been accepted.'
                : 'We\'re sorry, but your booking application has been rejected.')
            ->line('Booking reference: ' . $this->submission->reference_no)
            ->line('Room type: ' . $this->submission->roomTypeLabel());

        if ($this->submission->admin_notes) {
            $mail->line(($wasAccepted ? 'Note from our team: ' : 'Reason: ') . $this->submission->admin_notes);
        }

        return $mail
            ->action('View Booking', url('/sales/' . $this->submission->id . '/summary'))
            ->line('Thank you for choosing Subo Hotel!');
    }

    /**
     * Get the array representation of the notification (stored in the
     * `notifications` table and retrievable via GET /notifications).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $wasAccepted = $this->submission->approval_status === 'accepted';

        return [
            'submission_id' => $this->submission->id,
            'reference_no' => $this->submission->reference_no,
            'room_type' => $this->submission->room_type,
            'approval_status' => $this->submission->approval_status,
            'admin_notes' => $this->submission->admin_notes,
            'reviewed_by' => $this->submission->reviewer?->name,
            'reviewed_at' => optional($this->submission->reviewed_at)->toDateTimeString(),
            'message' => $wasAccepted
                ? "Your booking {$this->submission->reference_no} has been accepted."
                : "Your booking {$this->submission->reference_no} has been rejected.",
        ];
    }
}
