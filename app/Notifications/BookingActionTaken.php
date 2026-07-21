<?php

namespace App\Notifications;

use App\Models\SalesSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * SUBO HOTEL — Sent to the guest when an admin acts on their booking
 * in response to a contact message: either cancels it or updates the dates.
 */
class BookingActionTaken extends Notification
{
    use Queueable;

    /**
     * @param  SalesSubmission  $submission  The booking that was acted on.
     * @param  string           $action      'cancelled' | 'dates_updated'
     */
    public function __construct(
        public SalesSubmission $submission,
        public string $action,
    ) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $ref = $this->submission->reference_no;

        $message = match ($this->action) {
            'cancelled'        => "Your booking {$ref} has been cancelled by our team.",
            'dates_updated'    => "Your booking {$ref} dates have been updated by our team.",
            'refund_confirmed' => "Your refund request for booking {$ref} has been approved. Your refund will be processed within 5–7 business days.",
            default            => "Your booking {$ref} has been updated.",
        };

        return [
            'submission_id'  => $this->submission->id,
            'reference_no'   => $ref,
            'action'         => $this->action,
            'check_in_date'  => $this->submission->check_in_date->toDateString(),
            'check_out_date' => $this->submission->check_out_date->toDateString(),
            'admin_notes'    => $this->submission->admin_notes,
            'reviewed_by'    => $this->submission->reviewer?->name,
            'message'        => $message,
            'type_label'     => 'booking_action_taken',
        ];
    }
}
