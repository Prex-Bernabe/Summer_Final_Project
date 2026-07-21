@extends('layouts.app')

@section('title', 'Booking Applications')

@section('content')
    <h1 class="sh-step-title">Booking Applications</h1>
    <p class="sh-step-subtitle">Review guest booking submissions and accept or reject each one.</p>

    <div class="sh-actions" style="margin-bottom:16px;">
        <a href="{{ route('admin.bookings.index') }}" class="sh-btn sh-btn-secondary">All ({{ $counts['pending'] + $counts['accepted'] + $counts['rejected'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="sh-btn sh-btn-secondary">Pending ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'accepted']) }}" class="sh-btn sh-btn-secondary">Accepted ({{ $counts['accepted'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'rejected']) }}" class="sh-btn sh-btn-secondary">Rejected ({{ $counts['rejected'] }})</a>
    </div>

    <table class="sh-cost-table">
        <thead>
            <tr>
                <td><strong>Reference</strong></td>
                <td><strong>Guest</strong></td>
                <td><strong>Room</strong></td>
                <td><strong>Total</strong></td>
                <td><strong>Approval</strong></td>
                <td><strong>Action</strong></td>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->reference_no }}</td>
                    <td>{{ $booking->full_name }}</td>
                    <td>{{ $booking->roomTypeLabel() }}</td>
                    <td>&#8369;{{ number_format($booking->total_amount, 2) }}</td>
                    <td>{{ ucfirst($booking->approval_status) }}</td>
                    <td>
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="sh-btn sh-btn-primary" style="display:inline-block;padding:6px 14px;font-size:13px;">Review &rarr;</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="sh-muted">No bookings found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $bookings->links() }}
    </div>
@endsection