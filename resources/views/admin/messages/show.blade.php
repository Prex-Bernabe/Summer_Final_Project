@extends('layouts.app')

@section('title', 'Message from ' . $message->user->name)

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:flex-start;">
        <div>
            <h1 class="sh-step-title">{{ $message->subject }}</h1>
            <p class="sh-muted">
                From <strong>{{ $message->user->name }}</strong>
                &lt;{{ $message->user->email }}&gt;
                &middot; {{ $message->created_at->format('M j, Y \a\t g:i A') }}
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <span class="sh-pill {{ $message->requestTypePillClass() }}">{{ $message->requestTypeLabel() }}</span>
            @if ($message->isRefundRequest())
                @if ($message->refund_status === 'confirmed')
                    <span class="sh-pill sh-pill-accepted">Refund Confirmed</span>
                @else
                    <span class="sh-pill sh-pill-pending">Refund Pending</span>
                @endif
            @endif
            <span class="sh-pill {{ $message->is_read ? 'sh-pill-accepted' : 'sh-pill-pending' }}">
                {{ $message->is_read ? 'Read' : 'Unread' }}
            </span>
        </div>
    </div>

    {{-- Linked booking summary --}}
    @if ($message->salesSubmission)
        @php $booking = $message->salesSubmission; @endphp
        <div style="margin:20px 0;padding:14px 18px;background:rgba(180,144,63,0.08);border:1px solid rgba(180,144,63,0.25);border-radius:8px;">
            <p style="margin:0 0 4px;font-size:13px;">
                <strong>Related booking:</strong>
                {{ $booking->reference_no }}
                &middot; {{ $booking->roomTypeLabel() }}
                &middot; Check-in <strong>{{ $booking->check_in_date->format('M j, Y') }}</strong>
                &middot; Check-out <strong>{{ $booking->check_out_date->format('M j, Y') }}</strong>
                &middot; {{ $booking->nights }} night(s)
                &middot; Status:
                <strong class="sh-pill sh-pill-{{ $booking->approval_status }}" style="font-size:11px;">
                    {{ ucfirst($booking->approval_status) }}
                </strong>
                &nbsp;
                <a href="{{ route('admin.bookings.show', $booking) }}" class="sh-link-btn" style="font-size:12px;">
                    Full details &rarr;
                </a>
            </p>
        </div>
    @endif

    {{-- Full message body --}}
    <div style="margin-top:20px;padding:20px 24px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);border-radius:10px;line-height:1.7;white-space:pre-wrap;font-size:15px;">{{ $message->message }}</div>

    {{-- ── ADMIN ACTIONS (only when a booking is linked and not already cancelled) ── --}}
    @if ($message->salesSubmission && $message->salesSubmission->approval_status !== 'rejected')
        @php $booking = $message->salesSubmission; @endphp

        <div style="margin-top:32px;">
            <h2 class="sh-step-title" style="font-size:1.1rem;margin-bottom:6px;">Take Action on This Booking</h2>
            <p class="sh-muted" style="margin-bottom:20px;font-size:13px;">
                Actions below will update the booking and send the guest a notification immediately.
            </p>

            <div class="sh-field-row" style="align-items:flex-start;gap:24px;">

                {{-- Cancel booking --}}
                <form method="POST"
                      action="{{ route('admin.bookings.cancel', $booking) }}"
                      onsubmit="return confirm('Cancel booking {{ $booking->reference_no }}? The guest will be notified.')"
                      style="flex:1;min-width:260px;">
                    @csrf
                    @method('PATCH')
                    <div class="sh-field">
                        <label for="cancel_notes"><strong>Cancel Booking</strong></label>
                        <p class="sh-muted" style="font-size:12px;margin:2px 0 8px;">
                            Marks the booking as cancelled. Provide a reason for the guest.
                        </p>
                        <textarea
                            id="cancel_notes"
                            name="admin_notes"
                            rows="3"
                            placeholder="e.g. Cancelled as requested by guest due to change of plans."
                            required
                        ></textarea>
                        @error('admin_notes')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="sh-btn sh-btn-secondary">Cancel Booking</button>
                </form>

                {{-- Edit dates --}}
                <form method="POST"
                      action="{{ route('admin.bookings.update-dates', $booking) }}"
                      style="flex:1;min-width:260px;">
                    @csrf
                    @method('PATCH')
                    <div class="sh-field">
                        <label><strong>Update Booking Dates</strong></label>
                        <p class="sh-muted" style="font-size:12px;margin:2px 0 8px;">
                            Changes check-in / check-out and recalculates the total automatically.
                        </p>
                    </div>
                    <div class="sh-field">
                        <label for="check_in_date">New Check-in Date</label>
                        <input
                            type="date"
                            id="check_in_date"
                            name="check_in_date"
                            value="{{ old('check_in_date', $booking->check_in_date->toDateString()) }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                        @error('check_in_date')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sh-field">
                        <label for="check_out_date">New Check-out Date</label>
                        <input
                            type="date"
                            id="check_out_date"
                            name="check_out_date"
                            value="{{ old('check_out_date', $booking->check_out_date->toDateString()) }}"
                            min="{{ now()->addDay()->toDateString() }}"
                            required
                        >
                        @error('check_out_date')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sh-field">
                        <label for="date_notes">Note for guest <span class="sh-muted" style="font-weight:400;">(optional)</span></label>
                        <textarea
                            id="date_notes"
                            name="admin_notes"
                            rows="2"
                            placeholder="e.g. Dates updated as requested. Please review your new itinerary."
                        ></textarea>
                        @error('admin_notes')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="sh-btn sh-btn-primary">Update Dates &rarr;</button>
                </form>

            </div>
        </div>
    @endif

    {{-- ── REFUND CONFIRMATION PANEL (only for unconfirmed refund requests) ── --}}
    @if ($message->isRefundRequest() && $message->refund_status !== 'confirmed')
        <div style="margin-top:32px;padding:24px;background:rgba(229,62,62,0.06);border:1px solid rgba(229,62,62,0.22);border-radius:10px;">
            <h2 class="sh-step-title" style="font-size:1.1rem;margin-bottom:4px;color:#c53030;">
                💳 Confirm Refund
            </h2>
            <p class="sh-muted" style="margin-bottom:20px;font-size:13px;">
                Confirming the refund will mark the booking as cancelled and immediately notify the guest by email and in-app notification.
            </p>

            @if ($message->salesSubmission)
                <div style="margin-bottom:16px;padding:10px 14px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;font-size:13px;">
                    <strong>Booking:</strong> {{ $message->salesSubmission->reference_no }}
                    &middot; {{ $message->salesSubmission->roomTypeLabel() }}
                    &middot; Total paid: <strong>₱{{ number_format($message->salesSubmission->total_amount, 2) }}</strong>
                </div>
            @else
                <p class="sh-muted" style="font-size:13px;margin-bottom:16px;">
                    ⚠️ No booking is linked to this message. You can still confirm the refund and send the customer a note.
                </p>
            @endif

            <form method="POST"
                  action="{{ route('admin.messages.confirm-refund', $message) }}"
                  onsubmit="return confirm('Confirm refund for this request? The guest will be notified immediately.')">
                @csrf
                @method('PATCH')

                <div class="sh-field">
                    <label for="refund_notes">Refund Note to Customer <span style="color:#c53030;">*</span></label>
                    <textarea
                        id="refund_notes"
                        name="refund_notes"
                        rows="3"
                        placeholder="e.g. Your refund of ₱X,XXX has been approved and will be processed within 5–7 business days."
                        required
                    >{{ old('refund_notes') }}</textarea>
                    @error('refund_notes')
                        <span class="sh-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="sh-btn sh-btn-primary" style="background:#c53030;border-color:#c53030;">
                    Confirm Refund &rarr;
                </button>
            </form>
        </div>
    @endif

    {{-- Already-confirmed refund summary --}}
    @if ($message->isRefundRequest() && $message->refund_status === 'confirmed')
        <div style="margin-top:32px;padding:20px 24px;background:rgba(56,161,105,0.08);border:1px solid rgba(56,161,105,0.25);border-radius:10px;">
            <h2 class="sh-step-title" style="font-size:1.05rem;margin-bottom:8px;color:#276749;">
                ✅ Refund Confirmed
            </h2>
            <p style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $message->refund_notes }}</p>
        </div>
    @endif

    <div class="sh-actions" style="margin-top:32px;">
        <a href="{{ route('admin.messages.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Messages</a>
    </div>
@endsection
