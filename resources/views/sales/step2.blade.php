@extends('layouts.app')

@section('title', 'Step 2 - Booking Details')

@section('side-panel')
    <span class="sh-numeral">II</span>
    <span class="sh-eyebrow">Your Stay</span>
    <h2 class="sh-side-title">Choose your&nbsp;sanctuary</h2>
    <p class="sh-side-copy">From garden-view rooms to the Presidential Suite, select the space and dates that suit your escape.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Step 2 &middot; Booking Details</h1>
    <p class="sh-step-subtitle">Choose your room and stay dates.</p>

    <form method="POST" action="{{ route('sales.step.store', ['step' => 2]) }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="room_type">Room Type</label>
            @php $currentRoom = old('room_type', $wizard['step2']['room_type'] ?? ''); @endphp
            <select id="room_type" name="room_type" class="@error('room_type') is-invalid @enderror">
                <option value="">-- Select Room Type --</option>
                @foreach ($roomPrices as $key => $price)
                    <option value="{{ $key }}" @selected($currentRoom === $key)>
                        {{ ucfirst($key) }} &mdash; &#8369;{{ number_format($price) }} / night
                    </option>
                @endforeach
            </select>
            @error('room_type') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label>Stay Dates</label>
            <x-booking-calendar
                id="stay-dates-calendar"
                mode="range-select"
                check-in-name="check_in_date"
                check-out-name="check_out_date"
                :check-in-value="old('check_in_date', $wizard['step2']['check_in_date'] ?? '')"
                :check-out-value="old('check_out_date', $wizard['step2']['check_out_date'] ?? '')"
                :booked-dates-url="route('calendar.booked-dates')"
                :min-date="now()->toDateString()"
                room-type-field-id="room_type"
            />
            @error('check_in_date') <span class="sh-field-error">{{ $message }}</span> @enderror
            @error('check_out_date') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="number_of_guests">Number of Guests</label>
                <input type="number" id="number_of_guests" name="number_of_guests" min="1" max="10"
                       value="{{ old('number_of_guests', $wizard['step2']['number_of_guests'] ?? 1) }}"
                       class="@error('number_of_guests') is-invalid @enderror">
                @error('number_of_guests') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="sh-field">
                <label for="number_of_rooms">Number of Rooms</label>
                <input type="number" id="number_of_rooms" name="number_of_rooms" min="1" max="5"
                       value="{{ old('number_of_rooms', $wizard['step2']['number_of_rooms'] ?? 1) }}"
                       class="@error('number_of_rooms') is-invalid @enderror">
                @error('number_of_rooms') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="add_breakfast" value="1"
                    @checked(old('add_breakfast', $wizard['step2']['add_breakfast'] ?? false))>
                Add daily breakfast (&#8369;350 / guest / night)
            </label>
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="add_airport_transfer" value="1"
                    @checked(old('add_airport_transfer', $wizard['step2']['add_airport_transfer'] ?? false))>
                Add airport transfer (&#8369;800 flat fee)
            </label>
        </div>

        {{-- ── ADDITIONAL SERVICES ─────────────────────────────────────── --}}
        @if ($categories->isNotEmpty())
            @php $previouslySelected = old('selected_products', $wizard['step2']['selected_products'] ?? []); @endphp

            <div class="sh-field" style="margin-top:24px;">
                <label style="margin-bottom:12px;display:block;">Additional Services <span class="sh-muted" style="font-weight:400;">(optional)</span></label>
                <p class="sh-muted" style="font-size:13px;margin-bottom:16px;">Add any of our services to your booking. Each item will be included in your total.</p>

                @foreach ($categories as $category)
                    @if ($category->products->isNotEmpty())
                        <div style="margin-bottom:20px;">
                            <p style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--brass-light);margin-bottom:10px;">
                                {{ $category->name }}
                            </p>
                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;">
                                @foreach ($category->products as $product)
                                    @php $isChecked = in_array($product->id, (array) $previouslySelected); @endphp
                                    <label class="sh-service-card {{ $isChecked ? 'is-selected' : '' }}"
                                           style="cursor:pointer;padding:12px 14px;border:1px solid rgba(255,255,255,{{ $isChecked ? '0.35' : '0.1' }});border-radius:8px;background:rgba(255,255,255,{{ $isChecked ? '0.08' : '0.02' }});transition:all .2s;">
                                        <input
                                            type="checkbox"
                                            name="selected_products[]"
                                            value="{{ $product->id }}"
                                            @checked($isChecked)
                                            style="display:none;"
                                        >
                                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                                            <div>
                                                <p style="font-size:13px;font-weight:600;margin:0 0 2px;">{{ $product->name }}</p>
                                                @if ($product->description)
                                                    <p style="font-size:11px;opacity:.6;margin:0;">{{ str()->limit($product->description, 60) }}</p>
                                                @endif
                                            </div>
                                            <span style="font-size:13px;font-weight:700;white-space:nowrap;color:var(--brass-light);">
                                                &#8369;{{ number_format($product->price, 2) }}
                                            </span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach

                @error('selected_products')
                    <span class="sh-field-error">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="sh-field">
            <label for="special_requests">Special Requests (optional)</label>
            <textarea id="special_requests" name="special_requests" rows="3" maxlength="1000"
                      class="@error('special_requests') is-invalid @enderror">{{ old('special_requests', $wizard['step2']['special_requests'] ?? '') }}</textarea>
            @error('special_requests') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-actions">
            <a href="{{ route('sales.step.show', ['step' => 1]) }}" class="sh-btn sh-btn-secondary">&larr; Back</a>
            <button type="submit" class="sh-btn sh-btn-primary">Continue to Documents &rarr;</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle visual selection state on service cards.
            document.querySelectorAll('.sh-service-card').forEach(function (card) {
                card.addEventListener('click', function () {
                    const cb = card.querySelector('input[type="checkbox"]');
                    if (!cb) return;
                    const selected = cb.checked;
                    card.style.border = selected
                        ? '1px solid rgba(255,255,255,0.35)'
                        : '1px solid rgba(255,255,255,0.1)';
                    card.style.background = selected
                        ? 'rgba(255,255,255,0.08)'
                        : 'rgba(255,255,255,0.02)';
                });
            });

            const roomTypeSelect = document.getElementById('room_type');
            const calendarRoot = document.getElementById('stay-dates-calendar');
            if (!roomTypeSelect) return;

            // Remember each option's original label ("Deluxe — ₱4,200 /
            // night") so the "— N rooms left" suffix can be refreshed
            // repeatedly without stacking up.
            const baseLabels = new Map();
            Array.from(roomTypeSelect.options).forEach((opt) => {
                if (opt.value) baseLabels.set(opt.value, opt.textContent);
            });

            function applyStock(roomsLeft) {
                Array.from(roomTypeSelect.options).forEach((opt) => {
                    if (!opt.value || !baseLabels.has(opt.value)) return;
                    const base = baseLabels.get(opt.value);
                    const left = roomsLeft[opt.value];

                    if (left === undefined) {
                        opt.textContent = base;
                        opt.disabled = false;
                        return;
                    }

                    opt.textContent = left > 0
                        ? `${base} — ${left} room${left === 1 ? '' : 's'} left`
                        : `${base} — Fully booked`;
                    opt.disabled = left <= 0;
                });
            }

            function refreshRoomStock(checkIn, checkOut) {
                const params = new URLSearchParams();
                baseLabels.forEach((label, type) => params.append('types[]', type));
                if (checkIn) params.set('check_in', checkIn);
                if (checkOut) params.set('check_out', checkOut);

                fetch(`{{ route('calendar.room-stock') }}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                })
                    .then((res) => (res.ok ? res.json() : null))
                    .then((data) => {
                        if (data && data.rooms_left) applyStock(data.rooms_left);
                    })
                    .catch(() => {
                        // If the check fails, leave the plain labels alone
                        // rather than showing stale or misleading counts.
                    });
            }

            // Initial load uses today's date as a sensible default before
            // the guest has picked stay dates on the calendar below.
            refreshRoomStock(null, null);

            // Re-check the moment the guest picks/changes their stay
            // dates, since "rooms left" depends on the selected range.
            if (calendarRoot) {
                calendarRoot.addEventListener('bkcal:datechange', (e) => {
                    refreshRoomStock(e.detail.checkIn, e.detail.checkOut);
                });
            }
        });
    </script>
@endsection
