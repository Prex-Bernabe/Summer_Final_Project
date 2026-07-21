<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewContactMessage extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public ContactMessage $contactMessage) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification (stored in the
     * `notifications` table for admin users to see).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $preview = str()->limit($this->contactMessage->message, 100);

        return [
            'contact_message_id' => $this->contactMessage->id,
            'subject' => $this->contactMessage->subject,
            'customer_name' => $this->contactMessage->user->name,
            'customer_email' => $this->contactMessage->user->email,
            'message_preview' => $preview,
            'reference_no' => $this->contactMessage->salesSubmission?->reference_no,
            'message' => "{$this->contactMessage->user->name} sent a message: \"{$this->contactMessage->subject}\"",
            'type_label' => 'contact_message',
        ];
    }
}
