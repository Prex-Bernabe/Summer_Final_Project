@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
    <h1 class="sh-step-title">My Bookings</h1>
    <p class="sh-step-subtitle">Every booking you've submitted, and a calendar of your stay dates.</p>

    <x-booking-calendar
        mode="view"
        legend-label="Your bookings"
        :booked-dates-inline="$calendarRanges"
    />

    <table class="sh-cost-table">
        <thead>
            <tr>
                <td><strong>Reference</strong></td>
                <td><strong>Room</strong></td>
                <td><strong>Check-in</strong></td>
                <td><strong>Check-out</strong></td>
                <td><strong>Total</strong></td>
                <td><strong>Status</strong></td>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->reference_no }}</td>
                    <td>{{ $booking->roomTypeLabel() }}</td>
                    <td>{{ $booking->check_in_date->format('M j, Y') }}</td>
                    <td>{{ $booking->check_out_date->format('M j, Y') }}</td>
                    <td>&#8369;{{ number_format($booking->total_amount, 2) }}</td>
                    <td><span class="bkcal-status bkcal-status-{{ $booking->approval_status }}">{{ ucfirst($booking->approval_status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="sh-muted">You haven't made any bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="sh-actions">
        <a href="{{ route('sales.start') }}" class="sh-btn sh-btn-primary">Book Another Stay &rarr;</a>
    </div>
@endsection
