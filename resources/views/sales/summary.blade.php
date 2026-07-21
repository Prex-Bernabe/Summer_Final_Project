@extends('layouts.app')

@section('title', 'Booking Confirmed - ' . $submission->reference_no)

@section('content')
    <div class="sh-certificate">
        <div class="sh-summary-header">
            <div class="sh-seal" aria-hidden="true">
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width="1"/>
                    <text x="50" y="46" text-anchor="middle" font-family="Fraunces, serif" font-size="13" fill="currentColor">SUBO</text>
                    <text x="50" y="62" text-anchor="middle" font-family="Inter, sans-serif" font-size="7" letter-spacing="2" fill="currentColor">CONFIRMED</text>
                </svg>
            </div>
            <span class="sh-eyebrow sh-eyebrow-center">Reservation Confirmed</span>
            <h1 class="sh-step-title">Thank you, {{ $submission->full_name }}</h1>
            <p class="sh-step-subtitle">Your Subo Hotel reservation is complete. Please keep the reference below for your records.</p>
            <div class="sh-reference">Reference No. <strong>{{ $submission->reference_no }}</strong></div>

            @php
                $pillClass = match ($submission->approval_status) {
                    'accepted' => 'sh-pill-accepted',
                    'rejected' => 'sh-pill-rejected',
                    default => 'sh-pill-pending',
                };
            @endphp
            <p style="margin-top:10px;">
                Application status:
                <span class="sh-pill {{ $pillClass }}">{{ ucfirst($submission->approval_status) }}</span>
            </p>

            @if ($submission->admin_notes)
                <p class="sh-notif-reason" style="max-width:520px;margin-left:auto;margin-right:auto;text-align:left;">
                    <strong>{{ $submission->approval_status === 'accepted' ? 'Note from our team:' : 'Reason:' }}</strong>
                    {{ $submission->admin_notes }}
                </p>
            @endif
        </div>

    <div class="sh-review-grid">
        <div class="sh-review-block">
            <h3>Guest Information</h3>
            <dl>
                <dt>Full Name</dt><dd>{{ $submission->full_name }}</dd>
                <dt>Email</dt><dd>{{ $submission->email }}</dd>
                <dt>Phone</dt><dd>{{ $submission->phone }}</dd>
                <dt>Address</dt><dd>{{ $submission->address }}</dd>
                <dt>ID</dt><dd>{{ ucfirst(str_replace('_', ' ', $submission->id_type)) }} &mdash; {{ $submission->id_number }}</dd>
            </dl>
        </div>

        <div class="sh-review-block">
            <h3>Booking Details</h3>
            <dl>
                <dt>Room Type</dt><dd>{{ $submission->roomTypeLabel() }}</dd>
                <dt>Check-in</dt><dd>{{ $submission->check_in_date->format('M d, Y') }}</dd>
                <dt>Check-out</dt><dd>{{ $submission->check_out_date->format('M d, Y') }}</dd>
                <dt>Nights</dt><dd>{{ $submission->nights }}</dd>
                <dt>Guests</dt><dd>{{ $submission->number_of_guests }}</dd>
                <dt>Rooms</dt><dd>{{ $submission->number_of_rooms }}</dd>
                <dt>Breakfast Add-on</dt><dd>{{ $submission->add_breakfast ? 'Yes' : 'No' }}</dd>
                <dt>Airport Transfer</dt><dd>{{ $submission->add_airport_transfer ? 'Yes' : 'No' }}</dd>
                @if ($submission->special_requests)
                    <dt>Special Requests</dt><dd>{{ $submission->special_requests }}</dd>
                @endif
            </dl>
        </div>

        <div class="sh-review-block">
            <h3>Uploaded Documents</h3>
            <ul class="sh-file-list">
                @if ($idDocument)
                    <li>ID Document: {{ $idDocument->original_name }} ({{ $idDocument->humanSize() }})</li>
                @endif
                @if ($paymentProof)
                    <li>Payment Proof: {{ $paymentProof->original_name }} ({{ $paymentProof->humanSize() }})</li>
                @endif
                @forelse ($additionalDocuments as $doc)
                    <li>Additional: {{ $doc->original_name }} ({{ $doc->humanSize() }})</li>
                @empty
                    <li class="sh-muted">No additional documents attached.</li>
                @endforelse
            </ul>
        </div>

        <div class="sh-review-block sh-cost-block">
            <h3>Transaction Summary</h3>
            <table class="sh-cost-table">
                <tr>
                    <td>Room ({{ $submission->roomTypeLabel() }} &times; {{ $submission->nights }} night(s) &times; {{ $submission->number_of_rooms }} room(s))</td>
                    <td>&#8369;{{ number_format($submission->room_subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Add-ons</td>
                    <td>&#8369;{{ number_format($submission->addons_subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>VAT (12%)</td>
                    <td>&#8369;{{ number_format($submission->vat_amount, 2) }}</td>
                </tr>
                <tr class="sh-cost-total">
                    <td>Total Paid / Due</td>
                    <td>&#8369;{{ number_format($submission->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="sh-actions sh-actions-center">
        <a href="{{ route('sales.start') }}" class="sh-btn sh-btn-primary">Start a New Booking</a>
        <button type="button" onclick="window.print()" class="sh-btn sh-btn-secondary">Print This Receipt</button>
    </div>
    </div>
@endsection
