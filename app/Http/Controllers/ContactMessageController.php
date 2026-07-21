<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SalesSubmission;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SUBO HOTEL — Handles the customer "Contact Admin" message flow and the
 * admin inbox for reading and managing those messages.
 */
class ContactMessageController extends Controller
{
    // ── CUSTOMER SIDE ────────────────────────────────────────────────────────

    /**
     * GET /contact
     * Show the contact form. Pre-populate the booking dropdown with the
     * authenticated customer's own submissions.
     */
    public function create(Request $request): View
    {
        $bookings = SalesSubmission::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get(['id', 'reference_no', 'room_type', 'check_in_date', 'check_out_date']);

        return view('contact.create', compact('bookings'));
    }

    /**
     * POST /contact
     * Store the customer's message and notify the admin via database notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'request_type'        => ['required', 'string', 'in:general,date_change,refund'],
            'subject'             => ['required', 'string', 'max:150'],
            'message'             => ['required', 'string', 'max:2000'],
            'sales_submission_id' => [
                'nullable',
                'exists:sales_submissions,id',
                // Required when the customer is requesting a date change or refund.
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    if (in_array($request->input('request_type'), ['date_change', 'refund']) && empty($value)) {
                        $fail('Please select the booking this request relates to.');
                    }
                },
            ],
        ]);

        // If a booking was selected, make sure it belongs to this customer.
        if (! empty($validated['sales_submission_id'])) {
            SalesSubmission::where('id', $validated['sales_submission_id'])
                ->where('user_id', $request->user()->id)
                ->firstOrFail();
        }

        $refundStatus = $validated['request_type'] === 'refund' ? 'pending' : null;

        $contactMessage = ContactMessage::create([
            'user_id'             => $request->user()->id,
            'sales_submission_id' => $validated['sales_submission_id'] ?? null,
            'subject'             => $validated['subject'],
            'message'             => $validated['message'],
            'request_type'        => $validated['request_type'],
            'refund_status'       => $refundStatus,
        ]);

        // Notify every admin user.
        User::where('role', 'admin')->each(
            fn (User $admin) => $admin->notify(new NewContactMessage($contactMessage))
        );

        return redirect()->route('contact.create')
            ->with('success', 'Your message has been sent. Our team will get back to you soon.');
    }

    // ── ADMIN SIDE ───────────────────────────────────────────────────────────

    /**
     * GET /admin/messages
     * List all customer messages for the admin, newest first.
     * A "filter" query param lets the admin switch between unread/all.
     */
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');

        $query = ContactMessage::with(['user', 'salesSubmission'])
            ->orderByDesc('created_at');

        if ($filter === 'unread') {
            $query->where('is_read', false);
        }

        $messages = $query->paginate(15)->withQueryString();

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount', 'filter'));
    }

    /**
     * GET /admin/messages/{message}
     * Show a single message in full and mark it as read automatically.
     */
    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    /**
     * PATCH /admin/messages/{message}/read
     * Explicitly mark a message as read (used from the index list).
     */
    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    /**
     * PATCH /admin/messages/read-all
     * Mark every unread message as read at once.
     */
    public function markAllAsRead(): RedirectResponse
    {
        ContactMessage::where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'All messages marked as read.');
    }

    /**
     * PATCH /admin/messages/{message}/confirm-refund
     * Admin confirms the refund for a refund-request message.
     * Marks refund_status as 'confirmed', stores a note, and notifies the guest.
     */
    public function confirmRefund(Request $request, ContactMessage $message): RedirectResponse
    {
        $request->validate([
            'refund_notes' => ['required', 'string', 'max:1000'],
        ], [
            'refund_notes.required' => 'Please provide a note explaining the refund to the customer.',
        ]);

        $message->update([
            'refund_status' => 'confirmed',
            'refund_notes'  => $request->input('refund_notes'),
            'is_read'       => true,
        ]);

        // Cancel the linked booking and notify the guest if a booking is attached.
        if ($message->salesSubmission) {
            $message->salesSubmission->update([
                'approval_status' => 'rejected',
                'status'          => 'cancelled',
                'reviewed_by'     => $request->user()->id,
                'reviewed_at'     => now(),
                'admin_notes'     => $request->input('refund_notes'),
            ]);

            $message->salesSubmission->loadMissing(['user', 'reviewer']);
            $message->salesSubmission->user?->notify(
                new \App\Notifications\BookingActionTaken($message->salesSubmission, 'refund_confirmed')
            );
        }

        return redirect()
            ->route('admin.messages.show', $message)
            ->with('success', 'Refund confirmed and the guest has been notified.');
    }
}
