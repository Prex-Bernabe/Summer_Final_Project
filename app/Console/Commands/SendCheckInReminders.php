<?php

namespace App\Console\Commands;

use App\Mail\AdminCustomEmail;
use App\Models\SalesSubmission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendCheckInReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:remind-checkin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send check-in reminder emails to customers 24 hours before their check-in date';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $tomorrow = now()->addDay()->toDateString();

        $upcomingBookings = SalesSubmission::where('approval_status', 'accepted')
            ->whereDate('check_in_date', $tomorrow)
            ->with('user')
            ->get();

        if ($upcomingBookings->isEmpty()) {
            $this->info('No check-ins scheduled for tomorrow.');

            return Command::SUCCESS;
        }

        foreach ($upcomingBookings as $booking) {
            $message = "This is a friendly reminder that your check-in is tomorrow!\n\n";
            $message .= "Booking Details:\n";
            $message .= "Reference: {$booking->reference_no}\n";
            $message .= "Room Type: {$booking->roomTypeLabel()}\n";
            $message .= "Check-in Date: {$booking->check_in_date->format('l, F d, Y')}\n";
            $message .= "Check-out Date: {$booking->check_out_date->format('l, F d, Y')}\n";
            $message .= "Number of Guests: {$booking->number_of_guests}\n";
            $message .= "Number of Rooms: {$booking->number_of_rooms}\n\n";
            $message .= "We look forward to welcoming you to SUBO Hotel!\n\n";
            $message .= "Check-in time: 2:00 PM\n";
            $message .= "Please bring a valid ID and your booking reference number.";

            Mail::to($booking->email)->send(new AdminCustomEmail(
                recipientName: $booking->full_name,
                emailSubject: '🏨 Check-in Reminder - Tomorrow at SUBO Hotel',
                emailMessage: $message,
                adminName: 'SUBO Hotel Reception'
            ));
        }

        $this->info("Sent check-in reminders to {$upcomingBookings->count()} customer(s).");

        return Command::SUCCESS;
    }
}
