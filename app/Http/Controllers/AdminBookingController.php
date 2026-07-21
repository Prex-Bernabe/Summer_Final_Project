<?php

namespace App\Http\Controllers;

use App\Models\SalesSubmission;
use App\Notifications\BookingActionTaken;
use App\Notifications\SalesSubmissionReviewed;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    /**
     * GET /admin/bookings
     * Lists every booking application, pending ones first, so admin staff
     * can quickly see what still needs a decision.
     */
    public function index(Request $request)
    {
        $bookings = SalesSubmission::query()
            ->when($request->filled('status'), fn ($q) => $q->where('approval_status', $request->query('status')))
            ->orderByRaw("CASE approval_status WHEN 'pending' THEN 0 WHEN 'accepted' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Optimized: Single aggregated query instead of 3 separate count queries
        $countsQuery = SalesSubmission::selectRaw("
            COUNT(CASE WHEN approval_status = 'pending' THEN 1 END) as pending,
            COUNT(CASE WHEN approval_status = 'accepted' THEN 1 END) as accepted,
            COUNT(CASE WHEN approval_status = 'rejected' THEN 1 END) as rejected
        ")->first();

        $counts = [
            'pending' => (int) $countsQuery->pending,
            'accepted' => (int) $countsQuery->accepted,
            'rejected' => (int) $countsQuery->rejected,
        ];

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'counts' => $counts,
            'activeStatus' => $request->query('status'),
        ]);
    }

    /**
     * GET /admin/bookings/{submission}
     * Route-model-bound detail view an admin uses to review a single
     * booking application before deciding.
     */
    public function show(SalesSubmission $submission)
    {
        $submission->load(['files', 'user', 'reviewer']);

        return view('admin.bookings.show', ['submission' => $submission]);
    }

    /**
     * PATCH /admin/bookings/{submission}/accept
     */
    public function accept(Request $request, SalesSubmission $submission)
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'approval_status' => 'accepted',
            'status' => 'confirmed',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $this->notifyGuest($submission);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Booking {$submission->reference_no} was accepted.");
    }

    /**
     * PATCH /admin/bookings/{submission}/reject
     */
    public function reject(Request $request, SalesSubmission $submission)
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ], [
            'admin_notes.required' => 'Please give a reason for rejecting this booking.',
        ]);

        $submission->update([
            'approval_status' => 'rejected',
            'status' => 'cancelled',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $this->notifyGuest($submission);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Booking {$submission->reference_no} was rejected.");
    }

    /**
     * PATCH /admin/bookings/{submission}/cancel
     * Admin cancels an accepted (or pending) booking on behalf of the customer.
     * The customer is notified with the reason.
     */
    public function cancel(Request $request, SalesSubmission $submission)
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ], [
            'admin_notes.required' => 'Please provide a reason for the cancellation.',
        ]);

        $submission->update([
            'approval_status' => 'rejected',
            'status' => 'cancelled',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $this->notifyGuestOfAction($submission, 'cancelled');

        return redirect()
            ->route('admin.messages.index')
            ->with('success', "Booking {$submission->reference_no} has been cancelled and the guest has been notified.");
    }

    /**
     * PATCH /admin/bookings/{submission}/update-dates
     * Admin updates the check-in / check-out dates on behalf of the customer.
     * Nights and financials are recalculated. The customer is notified.
     */
    public function updateDates(Request $request, SalesSubmission $submission)
    {
        $request->validate([
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $checkIn = Carbon::parse($request->input('check_in_date'));
        $checkOut = Carbon::parse($request->input('check_out_date'));
        $nights = (int) $checkIn->diffInDays($checkOut);

        // Recalculate financials based on updated nights.
        $nightlyRate = $nights > 0 ? bcdiv((string) $submission->room_subtotal, (string) max($submission->nights, 1), 2) : '0';
        $roomSubtotal = bcmul($nightlyRate, (string) $nights, 2);
        $vatAmount = bcmul($roomSubtotal, '0.12', 2);
        $total = bcadd(bcadd($roomSubtotal, (string) $submission->addons_subtotal, 2), $vatAmount, 2);

        $submission->update([
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'nights' => $nights,
            'room_subtotal' => $roomSubtotal,
            'vat_amount' => $vatAmount,
            'total_amount' => $total,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $this->notifyGuestOfAction($submission, 'dates_updated');

        return redirect()
            ->route('admin.messages.index')
            ->with('success', "Booking {$submission->reference_no} dates updated and the guest has been notified.");
    }

    /**
     * Send a BookingActionTaken notification to the guest for cancel/date-edit actions.
     */
    private function notifyGuestOfAction(SalesSubmission $submission, string $action): void
    {
        $submission->loadMissing(['user', 'reviewer']);

        $submission->user?->notify(new BookingActionTaken($submission, $action));
    }

    /**
     * Send the accept/reject decision (and the admin's reason, if any) to
     * the guest who submitted the booking application. Submissions made
     * while signed out have no linked user, so there's nobody to notify.
     */
    private function notifyGuest(SalesSubmission $submission): void
    {
        $submission->loadMissing(['user', 'reviewer']);

        $submission->user?->notify(new SalesSubmissionReviewed($submission));
    }
}
