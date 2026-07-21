@extends('layouts.app')

@section('title', 'Step 4 - Review & Confirm')

@section('side-panel')
    <span class="sh-numeral">IV</span>
    <span class="sh-eyebrow">Final Review</span>
    <h2 class="sh-side-title">Confirm every&nbsp;detail</h2>
    <p class="sh-side-copy">One last look before we prepare your room. Sign below and your reservation is complete.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Step 4 &middot; Review &amp; Confirm</h1>
    <p class="sh-step-subtitle">Please check everything carefully before confirming your booking.</p>

    <div class="sh-review-grid">
        <div class="sh-review-block">
            <h3>Guest Information</h3>
            <dl>
                <dt>Full Name</dt><dd>{{ $wizard['step1']['full_name'] }}</dd>
                <dt>Email</dt><dd>{{ $wizard['step1']['email'] }}</dd>
                <dt>Phone</dt><dd>{{ $wizard['step1']['phone'] }}</dd>
                <dt>Address</dt><dd>{{ $wizard['step1']['address'] }}</dd>
                <dt>ID</dt><dd>{{ ucfirst(str_replace('_', ' ', $wizard['step1']['id_type'])) }} &mdash; {{ $wizard['step1']['id_number'] }}</dd>
            </dl>
        </div>

        <div class="sh-review-block">
            <h3>Booking Details</h3>
            <dl>
                <dt>Room Type</dt><dd>{{ ucfirst($wizard['step2']['room_type']) }}</dd>
                <dt>Check-in</dt><dd>{{ \Carbon\Carbon::parse($wizard['step2']['check_in_date'])->format('M d, Y') }}</dd>
                <dt>Check-out</dt><dd>{{ \Carbon\Carbon::parse($wizard['step2']['check_out_date'])->format('M d, Y') }}</dd>
                <dt>Nights</dt><dd>{{ $estimate['nights'] }}</dd>
                <dt>Guests</dt><dd>{{ $wizard['step2']['number_of_guests'] }}</dd>
                <dt>Rooms</dt><dd>{{ $wizard['step2']['number_of_rooms'] }}</dd>
                <dt>Breakfast</dt><dd>{{ !empty($wizard['step2']['add_breakfast']) ? 'Yes' : 'No' }}</dd>
                <dt>Airport Transfer</dt><dd>{{ !empty($wizard['step2']['add_airport_transfer']) ? 'Yes' : 'No' }}</dd>
                @if (!empty($wizard['step2']['special_requests']))
                    <dt>Special Requests</dt><dd>{{ $wizard['step2']['special_requests'] }}</dd>
                @endif
            </dl>
        </div>

        <div class="sh-review-block">
            <h3>Documents</h3>
            <dl>
                <dt>ID Document</dt><dd>{{ $wizard['step3']['id_document_name'] }}</dd>
                <dt>Payment Proof</dt><dd>{{ $wizard['step3']['payment_proof_name'] }}</dd>
                <dt>Additional Files</dt><dd>{{ $wizard['step3']['additional_count'] }} file(s)</dd>
            </dl>
        </div>

        <div class="sh-review-block sh-cost-block">
            <h3>Estimated Cost Breakdown</h3>
            <table class="sh-cost-table">
                <tr>
                    <td>Room ({{ ucfirst($wizard['step2']['room_type']) }} &times; {{ $estimate['nights'] }} night(s) &times; {{ $wizard['step2']['number_of_rooms'] }} room(s))</td>
                    <td>&#8369;{{ number_format($estimate['room_subtotal'], 2) }}</td>
                </tr>
                <tr>
                    <td>
                        Add-ons
                        @php
                            $addonLabels = [];
                            if (!empty($wizard['step2']['add_breakfast'])) { $addonLabels[] = 'breakfast'; }
                            if (!empty($wizard['step2']['add_airport_transfer'])) { $addonLabels[] = 'airport transfer'; }
                            if (!empty($estimate['selected_products']) && $estimate['selected_products']->isNotEmpty()) {
                                foreach ($estimate['selected_products'] as $sp) { $addonLabels[] = $sp->name; }
                            }
                        @endphp
                        @if (count($addonLabels))
                            <span class="sh-muted" style="font-size:12px;">({{ implode(', ', $addonLabels) }})</span>
                        @endif
                    </td>
                    <td>&#8369;{{ number_format($estimate['addons_subtotal'], 2) }}</td>
                </tr>
                <tr>
                    <td>VAT (12%)</td>
                    <td>&#8369;{{ number_format($estimate['vat_amount'], 2) }}</td>
                </tr>
                <tr class="sh-cost-total">
                    <td>Total Amount</td>
                    <td>&#8369;{{ number_format($estimate['total'], 2) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <form method="POST" action="{{ route('sales.step.store', ['step' => 4]) }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="signature_name">Digital Signature (type your full name exactly as in Step 1)</label>
            <input type="text" id="signature_name" name="signature_name" maxlength="100"
                   value="{{ old('signature_name') }}"
                   class="@error('signature_name') is-invalid @enderror">
            @error('signature_name') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="terms_accepted" value="1" @checked(old('terms_accepted'))
                    class="@error('terms_accepted') is-invalid @enderror">
                I have reviewed my booking and agree to the SUBO HOTEL Terms &amp; Conditions and cancellation policy.
            </label>
            @error('terms_accepted') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-actions">
            <a href="{{ route('sales.step.show', ['step' => 3]) }}" class="sh-btn sh-btn-secondary">&larr; Back</a>
            <button type="submit" class="sh-btn sh-btn-primary sh-btn-confirm">Confirm &amp; Submit Booking</button>
        </div>
    </form>
@endsection
