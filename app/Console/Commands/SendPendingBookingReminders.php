<?php

namespace App\Console\Commands;

use App\Mail\AdminCustomEmail;
use App\Models\SalesSubmission;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendPendingBookingReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:remind-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails to admin about pending bookings older than 24 hours';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $pendingBookings = SalesSubmission::where('approval_status', 'pending')
            ->where('created_at', '<=', now()->subHours(24))
            ->with('user')
            ->get();

        if ($pendingBookings->isEmpty()) {
            $this->info('No pending bookings requiring reminders.');

            return Command::SUCCESS;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $message = "You have {$pendingBookings->count()} booking(s) pending for more than 24 hours:\n\n";

            foreach ($pendingBookings as $booking) {
                $message .= "- {$booking->reference_no} from {$booking->full_name} ({$booking->email})\n";
                $message .= "  Check-in: {$booking->check_in_date->format('M d, Y')}\n";
                $message .= "  Submitted: {$booking->created_at->diffForHumans()}\n\n";
            }

            $message .= "Please review these bookings at your earliest convenience.";

            Mail::to($admin->email)->send(new AdminCustomEmail(
                recipientName: $admin->name,
                emailSubject: '⏳ Pending Booking Reminders - Action Required',
                emailMessage: $message,
                adminName: 'SUBO Hotel Automated System'
            ));
        }

        $this->info("Sent pending booking reminders to {$admins->count()} admin(s).");

        return Command::SUCCESS;
    }
}
