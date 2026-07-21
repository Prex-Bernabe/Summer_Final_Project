@props([
    'id' => 'bkcal-' . substr(uniqid(), -6),
    // 'range-select' → interactive picker used on the booking form.
    // 'view'         → read-only calendar that just plots existing bookings.
    'mode' => 'range-select',
    'checkInName' => 'check_in_date',
    'checkOutName' => 'check_out_date',
    'checkInValue' => null,
    'checkOutValue' => null,
    // Remote JSON feed of booked ranges (array of {check_in, check_out, room_type, status, ...}).
    'bookedDatesUrl' => null,
    // Alternative: pass the ranges directly instead of fetching them.
    'bookedDatesInline' => null,
    'minDate' => null,
    'legendLabel' => 'Existing bookings',
    // id of a <select name="room_type"> elsewhere on the page. When set,
    // the calendar only blocks a date if the SAME room type is already
    // booked there — a different room type booked that day is fine.
    'roomTypeFieldId' => null,
])

<div
    class="bkcal"
    id="{{ $id }}"
    data-mode="{{ $mode }}"
    @if($bookedDatesUrl) data-booked-url="{{ $bookedDatesUrl }}" @endif
    @if(!is_null($bookedDatesInline)) data-booked-inline='@json($bookedDatesInline)' @endif
    @if($minDate) data-min-date="{{ $minDate }}" @endif
    @if($roomTypeFieldId) data-room-type-field="{{ $roomTypeFieldId }}" @endif
    data-checkin-initial="{{ $checkInValue }}"
    data-checkout-initial="{{ $checkOutValue }}"
>
    @if($mode === 'range-select')
        <div class="bkcal-fields">
            <div class="bkcal-field">
                <label for="{{ $id }}-checkin">Check-in Date</label>
                <input
                    type="text"
                    id="{{ $id }}-checkin"
                    name="{{ $checkInName }}"
                    class="bkcal-input"
                    data-role="checkin-input"
                    value="{{ $checkInValue }}"
                    placeholder="Select on the calendar"
                    readonly
                    inputmode="none"
                    autocomplete="off"
                    required
                >
            </div>
            <div class="bkcal-field">
                <label for="{{ $id }}-checkout">Check-out Date</label>
                <input
                    type="text"
                    id="{{ $id }}-checkout"
                    name="{{ $checkOutName }}"
                    class="bkcal-input"
                    data-role="checkout-input"
                    value="{{ $checkOutValue }}"
                    placeholder="Select on the calendar"
                    readonly
                    inputmode="none"
                    autocomplete="off"
                    required
                >
            </div>
        </div>
        <p class="bkcal-hint">Dates can only be set by clicking the calendar below — typing isn't allowed.</p>
        @if($roomTypeFieldId)
            <p class="bkcal-conflict-msg" data-role="conflict-msg" hidden></p>
        @endif
    @endif

    <div class="bkcal-toolbar">
        <button type="button" class="bkcal-nav" data-nav="prev" aria-label="Previous month">&larr;</button>
        <span class="bkcal-title" data-role="title"></span>
        <button type="button" class="bkcal-nav" data-nav="next" aria-label="Next month">&rarr;</button>
    </div>

    <div class="bkcal-legend">
        <span><i class="bkcal-dot bkcal-dot-booked"></i> {{ $legendLabel }}</span>
        @if($mode === 'range-select' && $roomTypeFieldId)
            <span><i class="bkcal-dot bkcal-dot-conflict"></i> All rooms of this type taken</span>
        @endif
        @if($mode === 'range-select')
            <span><i class="bkcal-dot bkcal-dot-selected"></i> Your selection</span>
        @endif
    </div>

    <div class="bkcal-weekdays">
        <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
    </div>
    <div class="bkcal-grid" data-role="grid" role="grid" aria-label="Booking calendar"></div>

    <div class="bkcal-day-detail" data-role="day-detail" hidden></div>

    <div class="bkcal-range-summary" data-role="range-summary"></div>

    @if($mode === 'range-select')
        <button type="button" class="bkcal-clear" data-role="clear">Clear selection</button>
    @endif
</div>
