<?php

namespace App\Console\Commands;

use App\Mail\AdminCustomEmail;
use App\Models\SalesSubmission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendThankYouEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:send-thankyou';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send thank you emails to customers after their checkout date';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $yesterday = now()->subDay()->toDateString();

        // Get bookings that checked out yesterday and haven't been thanked yet
        $recentCheckouts = SalesSubmission::where('approval_status', 'accepted')
            ->whereDate('check_out_date', $yesterday)
            ->whereNull('thankyou_sent_at')
            ->with('user')
            ->get();

        if ($recentCheckouts->isEmpty()) {
            $this->info('No recent checkouts to thank.');

            return Command::SUCCESS;
        }

        foreach ($recentCheckouts as $booking) {
            $message = "Thank you for staying with us at SUBO Hotel!\n\n";
            $message .= "We hope you enjoyed your {$booking->nights}-night stay in our {$booking->roomTypeLabel()}.\n\n";
            $message .= "Your feedback is valuable to us. We'd love to hear about your experience!\n\n";
            $message .= "If you have any comments or suggestions, please don't hesitate to contact us.\n\n";
            $message .= "We look forward to welcoming you back soon!\n\n";
            $message .= "Special Offer: Book your next stay within 30 days and receive 10% off!";

            Mail::to($booking->email)->send(new AdminCustomEmail(
                recipientName: $booking->full_name,
                emailSubject: '💙 Thank You for Staying at SUBO Hotel',
                emailMessage: $message,
                adminName: 'SUBO Hotel Management'
            ));

            // Mark as thanked
            $booking->update(['thankyou_sent_at' => now()]);
        }

        $this->info("Sent thank you emails to {$recentCheckouts->count()} customer(s).");

        return Command::SUCCESS;
    }
}
