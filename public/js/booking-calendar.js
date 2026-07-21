/**
 * Subo Hotel — Booking Calendar Widget
 * ------------------------------------
 * Powers every element with class="bkcal" on the page. Two modes:
 *
 *   - "range-select": interactive check-in/check-out picker used on the
 *     booking form. Dates are set ONLY by clicking a day cell — the two
 *     text inputs are `readonly`, so there is no manual/typed entry.
 *
 *   - "view": read-only calendar that just plots existing bookings
 *     (used on the admin calendar page and the guest's "My Bookings"
 *     page). Clicking a day shows the bookings that fall on it.
 *
 * No external libraries are required — plain DOM + fetch().
 */
(function () {
    'use strict';

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function toISODate(date) {
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }

    function parseISODate(value) {
        if (!value) return null;
        const parts = value.split('-').map(Number);
        if (parts.length !== 3 || parts.some(isNaN)) return null;
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function startOfDay(date) {
        return new Date(date.getFullYear(), date.getMonth(), date.getDate());
    }

    function formatDisplay(date) {
        return date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function formatMonthTitle(date) {
        return date.toLocaleDateString(undefined, { year: 'numeric', month: 'long' });
    }

    /**
     * Expand a booked range into a Map of "YYYY-MM-DD" -> [entries].
     * Check-out day itself is treated as free (standard hotel convention —
     * the room turns over that day), so the range is [check_in, check_out).
     */
    function buildBookedIndex(ranges) {
        const index = new Map();

        (ranges || []).forEach((range) => {
            const start = parseISODate(range.check_in);
            const end = parseISODate(range.check_out);
            if (!start || !end) return;

            for (let d = new Date(start); d < end; d.setDate(d.getDate() + 1)) {
                const key = toISODate(d);
                if (!index.has(key)) index.set(key, []);
                index.get(key).push(range);
            }
        });

        return index;
    }

    // Each room type has this many physical rooms (Room 1/2/3 of that
    // type). A date only becomes unavailable for a room type once THIS
    // many overlapping bookings of that type already exist — must match
    // RoomTypeDateRangeAvailable::ROOM_STOCK on the server.
    const ROOM_STOCK = 3;

    // Normalizes room type values (e.g. "Deluxe", " deluxe ", "deluxe")
    // so comparisons between the <select> value and the booked-dates feed
    // aren't tripped up by case/whitespace differences.
    function normalizeRoomType(value) {
        return (value || '').toString().trim().toLowerCase();
    }

    // Does this booking entry count against the stock of `roomType`?
    function isSameRoomType(entry, roomType) {
        if (!roomType) return false;
        return normalizeRoomType(entry.room_type) === normalizeRoomType(roomType);
    }

    function initCalendar(root) {
        const mode = root.dataset.mode || 'view';
        const grid = root.querySelector('[data-role="grid"]');
        const title = root.querySelector('[data-role="title"]');
        const dayDetail = root.querySelector('[data-role="day-detail"]');
        const rangeSummary = root.querySelector('[data-role="range-summary"]');
        const clearBtn = root.querySelector('[data-role="clear"]');
        const checkinInput = root.querySelector('[data-role="checkin-input"]');
        const checkoutInput = root.querySelector('[data-role="checkout-input"]');

        const minDate = root.dataset.minDate ? startOfDay(parseISODate(root.dataset.minDate)) : null;

        // Optional: id of a <select name="room_type"> elsewhere on the page.
        // When present, the calendar only treats a day as "unavailable" if
        // a booking of that SAME room type already exists there — a
        // different room type booked on the same day is never a conflict.
        const roomTypeField = root.dataset.roomTypeField
            ? document.getElementById(root.dataset.roomTypeField)
            : null;
        const conflictMsg = root.querySelector('[data-role="conflict-msg"]');

        let checkIn = parseISODate(root.dataset.checkinInitial);
        let checkOut = parseISODate(root.dataset.checkoutInitial);
        let bookedIndex = new Map();
        let bookedRanges = [];

        function currentRoomType() {
            return roomTypeField ? roomTypeField.value : (root.dataset.roomType || null);
        }

        // Every entry booked on `date`, regardless of room type — used for
        // the informational "here's what's booked" display.
        function entriesOn(date) {
            return bookedIndex.get(toISODate(date)) || [];
        }

        // Only entries that share the currently-selected room type — used
        // to work out how many of that type's rooms are already taken.
        function conflictsOn(date) {
            const roomType = currentRoomType();
            if (!roomType) return [];
            return entriesOn(date).filter((e) => isSameRoomType(e, roomType));
        }

        // A day is only actually blocked once ALL of that room type's
        // rooms are booked — e.g. with ROOM_STOCK = 3, the 1st and 2nd
        // overlapping Presidential booking still leave a 3rd room free.
        function isDayBlocked(date) {
            return mode === 'range-select' && conflictsOn(date).length >= ROOM_STOCK;
        }

        // True if any day in [start, end) — the standard check-in/check-out
        // range convention — is blocked for the selected room type.
        function rangeHasConflict(start, end) {
            for (let d = new Date(startOfDay(start)); d < startOfDay(end); d.setDate(d.getDate() + 1)) {
                if (isDayBlocked(d)) return true;
            }
            return false;
        }

        function showConflictMessage(text) {
            if (!conflictMsg) return;
            if (!text) {
                conflictMsg.hidden = true;
                conflictMsg.textContent = '';
                return;
            }
            conflictMsg.hidden = false;
            conflictMsg.textContent = text;
        }

        // Remember each <option>'s original text (e.g. "Deluxe — ₱4,200 /
        // night") once, so repeated availability updates don't stack
        // " — N rooms left" onto itself over and over.
        function captureRoomTypeBaseLabels() {
            if (!roomTypeField) return;
            Array.from(roomTypeField.options).forEach((opt) => {
                if (opt.value && !opt.dataset.baseLabel) {
                    opt.dataset.baseLabel = opt.textContent;
                }
            });
        }

        // How many bookings of `roomType` overlap [start, end)?
        function overlappingCountForType(roomType, start, end) {
            let count = 0;
            bookedRanges.forEach((entry) => {
                if (!isSameRoomType(entry, roomType)) return;
                const entryStart = parseISODate(entry.check_in);
                const entryEnd = parseISODate(entry.check_out);
                if (!entryStart || !entryEnd) return;
                if (entryStart < end && entryEnd > start) count++;
            });
            return count;
        }

        // Appends " — N rooms left" (or "Fully booked") to every room type
        // option, based on whichever dates the guest has picked so far —
        // or on "today" as a sensible default before any dates are picked.
        function updateRoomTypeAvailability() {
            if (!roomTypeField) return;

            const today = startOfDay(new Date());
            const probeStart = checkIn ? startOfDay(checkIn) : today;
            const probeEnd = checkOut
                ? startOfDay(checkOut)
                : new Date(probeStart.getFullYear(), probeStart.getMonth(), probeStart.getDate() + 1);

            Array.from(roomTypeField.options).forEach((opt) => {
                if (!opt.value) return; // skip the "-- Select Room Type --" placeholder

                const base = opt.dataset.baseLabel || opt.textContent;
                const used = overlappingCountForType(opt.value, probeStart, probeEnd);
                const left = Math.max(0, ROOM_STOCK - used);
                const suffix = left > 0
                    ? ` — ${left} room${left === 1 ? '' : 's'} left`
                    : ' — Fully booked';

                opt.textContent = base + suffix;
                opt.disabled = left <= 0;
            });
        }

        captureRoomTypeBaseLabels();

        let viewDate = startOfDay(checkIn || (minDate || new Date()));
        viewDate.setDate(1);

        function loadBookedRanges() {
            const inlineAttr = root.dataset.bookedInline;
            if (inlineAttr) {
                try {
                    const parsed = JSON.parse(inlineAttr);
                    bookedRanges = Array.isArray(parsed) ? parsed : [];
                    bookedIndex = buildBookedIndex(bookedRanges);
                } catch (e) {
                    bookedRanges = [];
                    bookedIndex = new Map();
                }
                renderRangeSummary();
                render();
                return;
            }

            const url = root.dataset.bookedUrl;
            if (!url) {
                render();
                return;
            }

            fetch(url, { headers: { Accept: 'application/json' } })
                .then((res) => (res.ok ? res.json() : []))
                .then((ranges) => {
                    bookedRanges = Array.isArray(ranges) ? ranges : [];
                    bookedIndex = buildBookedIndex(bookedRanges);
                    renderRangeSummary();
                    render();
                })
                .catch(() => {
                    bookedRanges = [];
                    bookedIndex = new Map();
                    renderRangeSummary();
                    render();
                });
        }

        function roomLabel(entry) {
            return entry.room_type_label || entry.room_type || 'Room';
        }

        function renderRangeSummary() {
            if (!rangeSummary) return;

            if (bookedRanges.length === 0) {
                rangeSummary.innerHTML = '<p class="bkcal-range-empty">No dates are booked yet — pick any date on the calendar.</p>';
                return;
            }

            const today = startOfDay(new Date());
            const roomType = currentRoomType();

            const sorted = bookedRanges
                .slice()
                .sort((a, b) => new Date(a.check_in) - new Date(b.check_in));

            const rows = sorted
                .map((e) => {
                    const start = parseISODate(e.check_in);
                    const end = parseISODate(e.check_out);
                    if (!start || !end) return '';
                    if (mode === 'range-select' && end < today) return ''; // hide past ranges on the booking form

                    const ref = e.reference_no ? `${e.reference_no} &mdash; ` : '';
                    const guest = e.guest ? `${e.guest} &middot; ` : '';
                    const conflictClass = isSameRoomType(e, roomType) ? ' bkcal-range-row-conflict' : '';
                    return `<li class="${conflictClass.trim()}">${ref}${guest}${roomLabel(e)}: ` +
                        `<strong>${formatDisplay(start)} &rarr; ${formatDisplay(end)}</strong> ` +
                        `<span class="bkcal-status bkcal-status-${e.status}">${e.status}</span></li>`;
                })
                .filter(Boolean);

            const heading = roomType
                ? `Bookings marked in red below share your selected room type and count against its ${ROOM_STOCK}-room stock — a date only becomes unavailable once all ${ROOM_STOCK} are taken. Other room types never count against it:`
                : `Already booked:`;

            rangeSummary.innerHTML = rows.length
                ? `<p class="bkcal-range-heading">${heading}</p><ul>${rows.join('')}</ul>`
                : '<p class="bkcal-range-empty">No upcoming dates are booked yet — pick any date on the calendar.</p>';
        }

        function isBeforeMin(date) {
            return minDate ? startOfDay(date) < minDate : false;
        }

        function inSelectedRange(date) {
            if (!checkIn || !checkOut) return false;
            const t = startOfDay(date).getTime();
            return t > startOfDay(checkIn).getTime() && t < startOfDay(checkOut).getTime();
        }

        function isSameDay(a, b) {
            return a && b && startOfDay(a).getTime() === startOfDay(b).getTime();
        }

        let lastDispatchedCheckIn;
        let lastDispatchedCheckOut;

        function updateInputs() {
            if (checkinInput) checkinInput.value = checkIn ? toISODate(checkIn) : '';
            if (checkoutInput) checkoutInput.value = checkOut ? toISODate(checkOut) : '';

            const isoCheckIn = checkIn ? toISODate(checkIn) : null;
            const isoCheckOut = checkOut ? toISODate(checkOut) : null;
            if (isoCheckIn === lastDispatchedCheckIn && isoCheckOut === lastDispatchedCheckOut) return;
            lastDispatchedCheckIn = isoCheckIn;
            lastDispatchedCheckOut = isoCheckOut;

            root.dispatchEvent(new CustomEvent('bkcal:datechange', {
                detail: { checkIn: isoCheckIn, checkOut: isoCheckOut },
            }));
        }

        function showDayDetail(date) {
            const key = toISODate(date);
            const entries = bookedIndex.get(key) || [];

            if (!dayDetail) return;

            if (entries.length === 0) {
                dayDetail.hidden = true;
                dayDetail.innerHTML = '';
                return;
            }

            dayDetail.hidden = false;
            const roomType = currentRoomType();
            dayDetail.innerHTML =
                `<strong>${formatDisplay(date)}</strong><ul>` +
                entries
                    .map((e) => {
                        const ref = e.reference_no ? `${e.reference_no} &mdash; ` : '';
                        const guest = e.guest ? `${e.guest} &middot; ` : '';
                        const range = (e.check_in && e.check_out)
                            ? `${formatDisplay(parseISODate(e.check_in))} &rarr; ${formatDisplay(parseISODate(e.check_out))}`
                            : '';
                        const conflictClass = isSameRoomType(e, roomType) ? ' bkcal-range-row-conflict' : '';
                        return `<li class="${conflictClass.trim()}">${ref}${guest}${roomLabel(e)}<br>` +
                            `<span class="bkcal-range">${range}</span> ` +
                            `<span class="bkcal-status bkcal-status-${e.status}">${e.status}</span></li>`;
                    })
                    .join('') +
                '</ul>';
        }

        function handleDayClick(date) {
            if (mode === 'range-select') {
                if (isBeforeMin(date)) return;

                if (!checkIn || (checkIn && checkOut)) {
                    if (isDayBlocked(date)) {
                        showConflictMessage(`All ${ROOM_STOCK} ${currentRoomType()} rooms are already booked for that date. Pick a different date, or choose another room type.`);
                        return;
                    }
                    checkIn = date;
                    checkOut = null;
                    showConflictMessage(null);
                } else if (startOfDay(date) > startOfDay(checkIn)) {
                    if (rangeHasConflict(checkIn, date)) {
                        showConflictMessage(`All ${ROOM_STOCK} ${currentRoomType()} rooms are already booked for part of that range. Pick different dates, or choose another room type.`);
                        return;
                    }
                    checkOut = date;
                    showConflictMessage(null);
                } else {
                    if (isDayBlocked(date)) {
                        showConflictMessage(`All ${ROOM_STOCK} ${currentRoomType()} rooms are already booked for that date. Pick a different date, or choose another room type.`);
                        return;
                    }
                    checkIn = date;
                    checkOut = null;
                    showConflictMessage(null);
                }

                updateInputs();
                render();
            }

            // Show which existing bookings (with their check-in/check-out
            // dates) fall on the clicked day, in every mode — this is how
            // guests spot potential conflicts before confirming their own
            // dates, and how admins inspect a specific day at a glance.
            showDayDetail(date);
        }

        function render() {
            if (title) title.textContent = formatMonthTitle(viewDate);
            grid.innerHTML = '';

            updateRoomTypeAvailability();

            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();
            const firstOfMonth = new Date(year, month, 1);
            const startOffset = firstOfMonth.getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < startOffset; i++) {
                const filler = document.createElement('span');
                filler.className = 'bkcal-day bkcal-day-empty';
                grid.appendChild(filler);
            }

            const today = startOfDay(new Date());

            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(year, month, day);
                const key = toISODate(date);
                const entries = bookedIndex.get(key) || [];
                const conflicts = conflictsOn(date);
                const isFull = conflicts.length >= ROOM_STOCK;

                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'bkcal-day';
                cell.textContent = String(day);

                if (isSameDay(date, today)) cell.classList.add('bkcal-day-today');
                if (entries.length > 0) cell.classList.add('bkcal-day-booked');
                if (isFull) {
                    cell.classList.add('bkcal-day-conflict');
                } else if (conflicts.length > 0) {
                    cell.classList.add('bkcal-day-low-stock');
                }
                if (isSameDay(date, checkIn) || isSameDay(date, checkOut)) cell.classList.add('bkcal-day-selected');
                if (inSelectedRange(date)) cell.classList.add('bkcal-day-in-range');

                // A date only blocks outright once all ROOM_STOCK rooms of
                // the selected type are taken. Being before the minimum
                // date does too. Other room types never block selection.
                const disabled = mode === 'range-select' && (isBeforeMin(date) || isFull);
                if (disabled) {
                    cell.classList.add('bkcal-day-disabled');
                    cell.disabled = true;
                }

                if (conflicts.length > 0) {
                    cell.title = isFull
                        ? `All ${ROOM_STOCK} ${roomLabel(conflicts[0])} rooms booked`
                        : `${conflicts.length}/${ROOM_STOCK} ${roomLabel(conflicts[0])} rooms booked — ${ROOM_STOCK - conflicts.length} left`;
                } else if (entries.length > 0) {
                    cell.title = entries.length === 1
                        ? `Booked: ${roomLabel(entries[0])} (${entries[0].status})`
                        : `${entries.length} bookings on this date`;
                }

                cell.addEventListener('click', () => handleDayClick(date));
                grid.appendChild(cell);
            }

            updateInputs();
        }

        root.querySelectorAll('[data-nav]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const dir = btn.dataset.nav === 'next' ? 1 : -1;
                viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() + dir, 1);
                render();
            });
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                checkIn = null;
                checkOut = null;
                showConflictMessage(null);
                updateInputs();
                render();
            });
        }

        // Re-check availability whenever the guest changes the room type —
        // dates that were fine for "Standard" might now conflict under
        // "Deluxe", or vice versa. If the currently-selected date range no
        // longer works for the new room type, clear it rather than
        // silently submitting an invalid combination.
        if (roomTypeField) {
            roomTypeField.addEventListener('change', () => {
                if (checkIn && checkOut && rangeHasConflict(checkIn, checkOut)) {
                    checkIn = null;
                    checkOut = null;
                    showConflictMessage(`All ${ROOM_STOCK} ${currentRoomType()} rooms are already booked for your previous dates. Please pick new dates.`);
                    updateInputs();
                } else {
                    showConflictMessage(null);
                }
                renderRangeSummary();
                render();
            });
        }

        loadBookedRanges();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.bkcal').forEach(initCalendar);
    });
})();
