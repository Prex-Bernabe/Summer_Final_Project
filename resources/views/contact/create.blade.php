@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">Contact Our Team</h1>
            <p class="sh-step-subtitle">Have a concern about a booking? Need to change dates or request a refund? Send us a message and we'll get back to you.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="sh-alert sh-alert-success" style="margin:20px 0;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" style="margin-top:24px;">
        @csrf

        {{-- Request type --}}
        <div class="sh-field">
            <label for="request_type">Request Type <span style="color:var(--sh-danger,#e53e3e);">*</span></label>
            <select id="request_type" name="request_type" required>
                <option value="general"     {{ old('request_type', 'general') === 'general'     ? 'selected' : '' }}>General Enquiry</option>
                <option value="date_change" {{ old('request_type') === 'date_change' ? 'selected' : '' }}>Date Change Request</option>
                <option value="refund"      {{ old('request_type') === 'refund'      ? 'selected' : '' }}>Refund Request</option>
            </select>
            @error('request_type')
                <span class="sh-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Booking reference (optional, but required for date_change / refund) --}}
        @if ($bookings->isNotEmpty())
            <div class="sh-field" id="bookingField">
                <label for="sales_submission_id">
                    Related Booking
                    <span id="bookingRequiredMark" class="sh-muted" style="font-weight:400;"> (optional)</span>
                </label>
                <select id="sales_submission_id" name="sales_submission_id">
                    <option value="">— None / General enquiry —</option>
                    @foreach ($bookings as $booking)
                        <option value="{{ $booking->id }}" {{ old('sales_submission_id') == $booking->id ? 'selected' : '' }}>
                            {{ $booking->reference_no }}
                            &middot; {{ ucfirst($booking->room_type) }}
                            &middot; {{ $booking->check_in_date->format('M j, Y') }}
                        </option>
                    @endforeach
                </select>
                @error('sales_submission_id')
                    <span class="sh-field-error">{{ $message }}</span>
                @enderror
            </div>
        @endif

        {{-- Context hint that changes based on request type --}}
        <div id="requestHint" style="display:none;margin-bottom:16px;padding:12px 16px;border-radius:8px;font-size:13px;line-height:1.6;"></div>

        {{-- Subject --}}
        <div class="sh-field">
            <label for="subject">Subject <span style="color:var(--sh-danger,#e53e3e);">*</span></label>
            <input
                type="text"
                id="subject"
                name="subject"
                value="{{ old('subject') }}"
                placeholder="e.g. Request to cancel booking, Date change enquiry…"
                maxlength="150"
                required
            >
            @error('subject')
                <span class="sh-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Message body --}}
        <div class="sh-field">
            <label for="message">Message <span style="color:var(--sh-danger,#e53e3e);">*</span></label>
            <textarea
                id="message"
                name="message"
                rows="6"
                placeholder="Describe your concern in detail…"
                maxlength="2000"
                required
            >{{ old('message') }}</textarea>
            @error('message')
                <span class="sh-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="sh-actions" style="margin-top:8px;">
            <button type="submit" class="sh-btn sh-btn-primary">Send Message &rarr;</button>
            <a href="{{ route('my-bookings.index') }}" class="sh-btn sh-btn-secondary">Cancel</a>
        </div>
    </form>

    <script>
        (function () {
            const typeSelect   = document.getElementById('request_type');
            const hintBox      = document.getElementById('requestHint');
            const reqMark      = document.getElementById('bookingRequiredMark');
            const bookingField = document.getElementById('bookingField');
            const subjectInput = document.getElementById('subject');

            const hints = {
                date_change: {
                    bg:   'rgba(180,144,63,0.10)',
                    border: '1px solid rgba(180,144,63,0.35)',
                    text: '📅 <strong>Date Change Request</strong> — Please select your booking above and describe the new dates you would prefer. Our team will confirm availability and update your booking.',
                },
                refund: {
                    bg:   'rgba(229,62,62,0.08)',
                    border: '1px solid rgba(229,62,62,0.25)',
                    text: '💳 <strong>Refund Request</strong> — Please select your booking above and explain the reason for your refund request. Refunds are processed within 5–7 business days after approval.',
                },
            };

            function update() {
                const val = typeSelect.value;

                // Hint box
                if (hints[val]) {
                    hintBox.style.display        = 'block';
                    hintBox.style.background      = hints[val].bg;
                    hintBox.style.border          = hints[val].border;
                    hintBox.innerHTML             = hints[val].text;
                } else {
                    hintBox.style.display = 'none';
                }

                // Booking field required indicator
                if (bookingField) {
                    if (val === 'date_change' || val === 'refund') {
                        reqMark.textContent = ' *';
                        reqMark.style.color = 'var(--sh-danger, #e53e3e)';
                        reqMark.style.fontWeight = '600';
                        document.getElementById('sales_submission_id').required = true;
                    } else {
                        reqMark.textContent = ' (optional)';
                        reqMark.style.color = '';
                        reqMark.style.fontWeight = '400';
                        document.getElementById('sales_submission_id').required = false;
                    }
                }

                // Auto-fill subject placeholder based on type
                const placeholders = {
                    date_change: 'e.g. Request to change check-in date for booking #REF…',
                    refund:      'e.g. Refund request for booking #REF due to…',
                    general:     'e.g. Question about hotel amenities…',
                };
                subjectInput.placeholder = placeholders[val] ?? placeholders.general;
            }

            typeSelect.addEventListener('change', update);
            update(); // initialise on load
        })();
    </script>
@endsection
